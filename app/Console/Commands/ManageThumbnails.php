<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Post; // Import model Post jika diperlukan untuk pengecekan thumbnail

class ManageThumbnails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'thumbnails:clean {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membersihkan file thumbnail yang tidak digunakan lagi di folder public/uploads/thumbnails.';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        // Path folder thumbnails
        $thumbnailPath = public_path('uploads/thumbnails');

        // Mengambil semua file di folder thumbnails
        $files = File::allFiles($thumbnailPath);

        foreach ($files as $file) {
            // Mengecek apakah file digunakan atau tidak
            if ($this->isUnused($file)) {
                if ($this->option('dry-run')) {
                    // Menampilkan file yang tidak digunakan
                    $this->info("File tidak digunakan: " . $file->getFilename());
                } else {
                    // Menghapus file yang tidak digunakan
                    File::delete($file);
                    $this->info("Menghapus file: " . $file->getFilename());
                }
            }
        }
    }

    /**
     * Memeriksa apakah file tidak digunakan lagi.
     *
     * @param  \Symfony\Component\Finder\SplFileInfo  $file
     * @return bool
     */
    protected function isUnused($file)
    {
        // Logika untuk memeriksa apakah file masih digunakan dalam database
        // Misalnya, cek apakah ada postingan yang menggunakan thumbnail tersebut

        // Ambil nama file dari path
        $filename = $file->getFilename();

        // Periksa apakah file digunakan oleh postingan dalam database
        return !Post::where('thumbnail', 'uploads/thumbnails/' . $filename)->exists();
    }
}