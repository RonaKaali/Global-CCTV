<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileUploadHelper
{
    /**
     * Upload file ke public/uploads (langsung accessible tanpa symlink)
     * 
     * @param UploadedFile $file
     * @param string $directory contoh: 'blogs', 'portfolio/gallery'
     * @return string path relatif untuk disimpan di database
     */
    public static function upload(UploadedFile $file, string $directory): string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(40) . '.' . $extension;
        $fullPath = public_path('uploads/' . $directory);
        
        // Buat folder jika belum ada
        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        $file->move($fullPath, $filename);
        
        return $directory . '/' . $filename;
    }

    /**
     * Hapus file dari public/uploads
     */
    public static function delete(?string $relativePath): bool
    {
        if (!$relativePath) {
            return false;
        }
        
        $fullPath = public_path('uploads/' . $relativePath);
        
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }
}
