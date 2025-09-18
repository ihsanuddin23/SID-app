<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_number',
        'letter_type',
        'nik',
        'name',
        'phone',
        'session_id',
        'form_data',
        'status',
        'processed_at',
    ];

    protected $casts = [
        'form_data' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Mendapatkan nama jenis surat yang mudah dibaca
     */
    public function getLetterTypeNameAttribute()
    {
        $types = [
            'surat_pindah' => 'Surat Keterangan Pindah',
            'surat_miskin' => 'Surat Keterangan Miskin',
            'surat_pengantar' => 'Surat Keterangan Pengantar',
        ];

        return $types[$this->letter_type] ?? $this->letter_type;
    }

    /**
     * Mendapatkan nama status yang mudah dibaca
     */
    public function getStatusNameAttribute()
    {
        $statuses = [
            'pending' => 'Menunggu Diproses',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Mendapatkan durasi pemrosesan dalam format yang mudah dibaca
     */
    public function getProcessingDurationAttribute()
    {
        if (!$this->processed_at) {
            return '-';
        }

        $created = $this->created_at;
        $processed = $this->processed_at;

        $diffInHours = $created->diffInHours($processed);

        if ($diffInHours < 24) {
            return $diffInHours . ' jam';
        } else {
            $diffInDays = $created->diffInDays($processed);
            return $diffInDays . ' hari';
        }
    }

    /**
     * Mendapatkan percakapan terkait
     */
    public function conversations()
    {
        if (!$this->session_id) {
            return collect([]);
        }

        return ChatbotConversation::where('session_id', $this->session_id)
                                 ->orderBy('created_at', 'asc')
                                 ->get();
    }

    /**
     * Scope query untuk surat yang belum diproses
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope query untuk surat yang sedang diproses
     */
    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    /**
     * Scope query untuk surat yang sudah selesai
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope query untuk surat yang ditolak
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
