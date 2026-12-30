<?php

namespace App\Services\Time;

use Illuminate\Support\Facades\File;

class TimeBrandingService
{
    public function logoPath(): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $directory = storage_path('app/time/branding');
        File::ensureDirectoryExists($directory);
        $path = $directory.DIRECTORY_SEPARATOR.'calmathics-time-logo.png';

        if (is_file($path)) {
            return $path;
        }

        $width = 840;
        $height = 180;
        $image = imagecreatetruecolor($width, $height);
        imageantialias($image, true);

        $white = imagecolorallocate($image, 255, 255, 255);
        $blue = imagecolorallocate($image, 69, 103, 183);
        $blueDark = imagecolorallocate($image, 52, 84, 158);
        $gold = imagecolorallocate($image, 212, 167, 44);
        $navy = imagecolorallocate($image, 6, 13, 32);

        imagefill($image, 0, 0, $white);

        // Rounded blue mark.
        $this->roundedRectangle($image, 18, 24, 132, 132, 26, $blueDark);
        $this->roundedRectangle($image, 22, 20, 128, 128, 24, $blue);

        $font = $this->fontPath(true);
        $fontRegular = $this->fontPath(false);

        if ($font !== null) {
            imagettftext($image, 54, 0, 52, 108, $white, $font, 'C');
            imagettftext($image, 39, 0, 184, 92, $navy, $font, 'CalMathics');
            imagettftext($image, 18, 0, 186, 130, $gold, $fontRegular ?? $font, 'TiME  |  Technology-Integrated Mathematics Education');
        } else {
            imagestring($image, 5, 58, 72, 'C', $white);
            imagestring($image, 5, 190, 62, 'CalMathics', $navy);
            imagestring($image, 3, 190, 100, 'TiME Programme', $gold);
        }

        imagepng($image, $path);
        imagedestroy($image);

        return $path;
    }

    public function dataUri(?string $path): ?string
    {
        if ($path === null || ! is_file($path)) {
            return null;
        }

        $mime = mime_content_type($path) ?: 'image/png';

        return 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($path));
    }

    private function fontPath(bool $bold): ?string
    {
        $names = $bold
            ? ['DejaVuSans-Bold.ttf', 'DejaVuSans.ttf']
            : ['DejaVuSans.ttf'];

        foreach ($names as $name) {
            $path = base_path('vendor/dompdf/dompdf/lib/fonts/'.$name);

            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function roundedRectangle(
        mixed $image,
        int $x1,
        int $y1,
        int $x2,
        int $y2,
        int $radius,
        int $color
    ): void {
        imagefilledrectangle($image, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
        imagefilledrectangle($image, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
        imagefilledellipse($image, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
    }
}
