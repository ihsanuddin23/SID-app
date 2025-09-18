<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLetter;
use App\Models\ChatbotConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class ChatbotLetterController extends Controller
{
    /**
     * Menampilkan daftar surat
     */
    public function index(Request $request)
    {
        $query = ChatbotLetter::query();

        // Filter berdasarkan jenis surat
        if ($request->has('letter_type') && $request->letter_type) {
            $query->where('letter_type', $request->letter_type);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pencarian berdasarkan NIK, nama, atau nomor antrian
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('queue_number', 'like', "%{$search}%");
            });
        }

        // Urutkan berdasarkan tanggal terbaru secara default
        $letters = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('backend.chatbot-letters.index', compact('letters'));
    }

    /**
     * Menampilkan detail surat
     */
    public function show($id)
    {
        $letter = ChatbotLetter::findOrFail($id);

        // Dapatkan riwayat percakapan jika ada
        $conversations = ChatbotConversation::where('session_id', $letter->session_id ?? '')
                                           ->orderBy('created_at', 'asc')
                                           ->get();

        return view('backend.chatbot-letters.show', compact('letter', 'conversations'));
    }

    /**
     * Memperbarui status surat
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,processing,completed,rejected',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $letter = ChatbotLetter::findOrFail($id);

            // Update status
            $letter->status = $request->status;

            // Jika status diubah menjadi 'completed' atau 'rejected', simpan waktu pemrosesan
            if (in_array($request->status, ['completed', 'rejected'])) {
                $letter->processed_at = now();
            }

            // Simpan catatan admin jika ada
            if ($request->has('notes')) {
                $formData = $letter->form_data;
                $formData['admin_notes'] = $request->notes;
                $letter->form_data = $formData;
            }

            $letter->save();

            // Log aktivitas
            Log::info('Letter status updated', [
                'letter_id' => $letter->id,
                'queue_number' => $letter->queue_number,
                'new_status' => $request->status,
                'admin_id' => auth()->id(),
                'admin_name' => auth()->user()->name ?? 'Unknown',
            ]);

            return redirect()->route('backend.chatbot-letters.show', $letter->id)
                ->with('success', 'Status surat berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating letter status: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan saat memperbarui status surat. Silakan coba lagi.');
        }
    }

    /**
     * Ekspor data surat ke Excel/CSV
     */
    public function export(Request $request)
    {
        $query = ChatbotLetter::query();

        // Filter berdasarkan jenis surat
        if ($request->has('letter_type') && $request->letter_type) {
            $query->where('letter_type', $request->letter_type);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $letters = $query->orderBy('created_at', 'desc')->get();

        // Siapkan data untuk ekspor
        $data = [];
        $headers = [
            'Nomor Antrian',
            'Jenis Surat',
            'NIK',
            'Nama',
            'Telepon',
            'Status',
            'Tanggal Pengajuan',
            'Tanggal Diproses'
        ];

        $data[] = $headers;

        foreach ($letters as $letter) {
            $letterType = [
                'surat_pindah' => 'Surat Keterangan Pindah',
                'surat_miskin' => 'Surat Keterangan Miskin',
                'surat_pengantar' => 'Surat Keterangan Pengantar',
            ][$letter->letter_type] ?? $letter->letter_type;

            $status = [
                'pending' => 'Menunggu',
                'processing' => 'Diproses',
                'completed' => 'Selesai',
                'rejected' => 'Ditolak',
            ][$letter->status] ?? $letter->status;

            $data[] = [
                $letter->queue_number,
                $letterType,
                $letter->nik,
                $letter->name,
                $letter->phone,
                $status,
                $letter->created_at->format('d-m-Y H:i'),
                $letter->processed_at ? $letter->processed_at->format('d-m-Y H:i') : '-',
            ];
        }

        // Buat file CSV
        $filename = 'daftar_surat_' . date('YmdHis') . '.csv';
        $fp = fopen('php://temp', 'w');

        foreach ($data as $row) {
            fputcsv($fp, $row);
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Menampilkan laporan statistik surat
     */
    public function report()
    {
        // Statistik berdasarkan jenis surat
        $letterTypeStats = ChatbotLetter::selectRaw('letter_type, count(*) as total')
                                        ->groupBy('letter_type')
                                        ->get()
                                        ->map(function ($item) {
                                            $item->letter_type_name = [
                                                'surat_pindah' => 'Surat Keterangan Pindah',
                                                'surat_miskin' => 'Surat Keterangan Miskin',
                                                'surat_pengantar' => 'Surat Keterangan Pengantar',
                                            ][$item->letter_type] ?? $item->letter_type;
                                            return $item;
                                        });

        // Statistik berdasarkan status
        $statusStats = ChatbotLetter::selectRaw('status, count(*) as total')
                                    ->groupBy('status')
                                    ->get()
                                    ->map(function ($item) {
                                        $item->status_name = [
                                            'pending' => 'Menunggu',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'rejected' => 'Ditolak',
                                        ][$item->status] ?? $item->status;
                                        return $item;
                                    });

        // Statistik berdasarkan bulan
        $monthlyStats = ChatbotLetter::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, count(*) as total')
                                     ->groupBy('year', 'month')
                                     ->orderBy('year', 'desc')
                                     ->orderBy('month', 'desc')
                                     ->limit(12)
                                     ->get()
                                     ->map(function ($item) {
                                         $monthNames = [
                                             1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                             5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                             9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                         ];
                                         $item->month_name = $monthNames[$item->month];
                                         $item->period = $item->month_name . ' ' . $item->year;
                                         return $item;
                                     });

        // Rata-rata waktu pemrosesan (dalam jam)
        $avgProcessingTime = ChatbotLetter::whereNotNull('processed_at')
                                          ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, processed_at)) as avg_hours')
                                          ->first()
                                          ->avg_hours ?? 0;

        // Total surat yang belum diproses
        $pendingCount = ChatbotLetter::where('status', 'pending')->count();

        // Total surat yang sudah selesai
        $completedCount = ChatbotLetter::where('status', 'completed')->count();

        // Total semua surat
        $totalCount = ChatbotLetter::count();

        return view('backend.chatbot-letters.report', compact(
            'letterTypeStats',
            'statusStats',
            'monthlyStats',
            'avgProcessingTime',
            'pendingCount',
            'completedCount',
            'totalCount'
        ));
    }
}
