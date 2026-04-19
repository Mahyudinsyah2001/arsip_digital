<?php

// app/Http/Controllers/DatabaseController.php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;


class DatabaseController extends Controller
{
    public function downloadDatabase()
    {
        // Implementasi logika untuk mengunduh database
        // Contoh: Membuat file database.sql dan mengunduhnya
        $file = storage_path('app/database.sql');
        exec("mysqldump -u".env('localhost')." -p".env('DB_PASSWORD')." ".env('geopark')." > $file");

        return response()->download($file)->deleteFileAfterSend(true);
    }

    public function hapus()
    {
        // Eksekusi perintah artisan untuk menghapus dan refresh database
        Artisan::call('migrate:refresh --seed');
        File::deleteDirectory(storage_path('app/public'));
        return redirect()->back()->with('success', 'Database telah dihapus dan di-refresh.');
    }
}


