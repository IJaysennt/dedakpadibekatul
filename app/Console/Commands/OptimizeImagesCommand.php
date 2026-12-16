<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImagesCommand extends Command
{
    protected $signature = 'images:optimize';
    protected $description = 'Resize dan kompres otomatis gambar di public/images dan storage/app/public dari MB ke KB';

    public function handle(): int
    {
        if (env('VERCEL') || ! is_writable(public_path('images'))) {
            $this->info('Skipping image optimization on read-only filesystem.');

            return self::SUCCESS;
        }

        if (!extension_loaded('gd')) {
            $this->error('Ekstensi PHP GD belum aktif. Aktifkan extension=gd di php.ini terlebih dahulu.');
            return self::FAILURE;
        }

        ini_set('memory_limit', '512M');

        $directories = [
            public_path('images'),
            storage_path('app/public'),
        ];

        $totalSavedBytes = 0;
        $processedCount = 0;

        foreach ($directories as $dir) {
            if (!File::isDirectory($dir)) {
                continue;
            }

            foreach (File::allFiles($dir) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    continue;
                }

                $path = $file->getRealPath();
                $filename = strtolower($file->getFilename());
                $originalSize = filesize($path);

                // Tentukan batas lebar maksimal berdasarkan jenis foto
                $isHero = str_contains($filename, 'hero') || str_contains($filename, 'katalog-');
                $isLogo = str_contains($filename, 'logo');

                $maxWidth = $isLogo ? 300 : ($isHero ? 1600 : 960);
                $quality  = $isLogo ? 85 : ($isHero ? 80 : 78);

                $saved = $this->compressImage($path, $ext, $maxWidth, $quality);

                if ($saved > 0) {
                    $totalSavedBytes += $saved;
                    $processedCount++;
                    $newSizeKb = round(filesize($path) / 1024, 1);
                    $oldSizeKb = round($originalSize / 1024, 1);
                    $this->line("✓ {$file->getFilename()}: {$oldSizeKb} KB → {$newSizeKb} KB");
                }
            }
        }

        $savedMb = round($totalSavedBytes / 1024 / 1024, 2);
        $this->info("Selesai! {$processedCount} foto dioptimalkan, menghemat total {$savedMb} MB.");

        return self::SUCCESS;
    }

    private function compressImage(string $path, string $ext, int $maxWidth, int $quality): int
    {
        $info = @getimagesize($path);
        if (!$info) {
            return 0;
        }

        [$width, $height] = $info;
        $originalSize = filesize($path);

        $source = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png'         => @imagecreatefrompng($path),
            default       => null,
        };

        if (!$source) {
            return 0;
        }

        // Perbaiki orientasi foto HP (EXIF) jika ada
        if (in_array($ext, ['jpg', 'jpeg']) && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            $orientation = $exif['Orientation'] ?? 1;
            $source = match ($orientation) {
                3 => imagerotate($source, 180, 0),
                6 => imagerotate($source, -90, 0),
                8 => imagerotate($source, 90, 0),
                default => $source,
            };
            $width = imagesx($source);
            $height = imagesy($source);
        }

        // Perkecil dimensi jika melebihi batas maksimal
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($ext === 'png') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($source);
            $source = $resized;
        }

        $tempPath = $path . '.tmp';

        if (in_array($ext, ['jpg', 'jpeg'])) {
            imageinterlace($source, true); // Progressive JPEG agar muncul bertahap saat loading
            imagejpeg($source, $tempPath, $quality);
        } else {
            $pngCompression = (int) round((100 - $quality) / 10);
            imagepng($source, $tempPath, max(6, min(9, $pngCompression)));
        }

        imagedestroy($source);

        if (!file_exists($tempPath)) {
            return 0;
        }

        $newSize = filesize($tempPath);

        // Timpa file asli hanya jika ukuran barunya lebih kecil
        if ($newSize > 0 && $newSize < $originalSize) {
            rename($tempPath, $path);
            return $originalSize - $newSize;
        }

        @unlink($tempPath);
        return 0;
    }
}
