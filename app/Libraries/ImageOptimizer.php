<?php

namespace App\Libraries;

class ImageOptimizer
{
    /**
     * Resize and compress an uploaded image in-place using GD (CI4 Image service).
     * Silently skips if GD is unavailable or file is missing, so uploads never fail.
     */
    public static function optimize(string $filePath, int $maxWidth = 1200, int $quality = 80): void
    {
        if (!is_file($filePath) || !extension_loaded('gd')) {
            return;
        }

        try {
            $info = @getimagesize($filePath);
            if (!$info) {
                return;
            }

            $width = $info[0] ?? 0;
            $image = \Config\Services::image('gd')->withFile($filePath);

            if ($width > $maxWidth) {
                $image->resize($maxWidth, $maxWidth, true, 'width');
            }

            $image->save($filePath, $quality);
        } catch (\Throwable $e) {
            log_message('warning', 'ImageOptimizer skipped for ' . $filePath . ': ' . $e->getMessage());
        }
    }
}
