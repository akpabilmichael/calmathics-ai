<?php

namespace App\Services\Time;

use Illuminate\Support\Facades\File;

class TimeChartService
{
    private const BLUE = [69, 103, 183];

    private const GOLD = [212, 167, 44];

    private const NAVY = [6, 13, 32];

    private const MUTED = [93, 107, 138];

    private const LINE = [227, 232, 241];

    private const SOFT = [238, 243, 255];

    /**
     * Horizontal percentage bars, used for competency familiarity and
     * confidence charts.
     *
     * @param  array<int, array{label: string, value: float|int|null}>  $items
     */
    public function horizontalBarChart(
        string $key,
        string $title,
        array $items,
        float $max = 100,
        string $suffix = '%'
    ): ?string {
        $cacheKey = md5($key.'|'.$title.'|'.$max.'|'.$suffix.'|'.json_encode($items));

        return $this->render($cacheKey, function ($image, array $colors, int $width) use ($title, $items, $max, $suffix) {
            $this->drawTitle($image, $title, $colors, $width);
            $this->drawLegendNote($image, 'Percentage of valid responses', $colors, $width);

            $top = 82;
            $rowHeight = 34;
            $labelWidth = 310;
            $barX = 340;
            $barMax = $width - $barX - 100;

            if ($items === []) {
                $this->text($image, 11, 28, $top + 12, $colors['muted'], 'No data recorded.');
            }

            foreach (array_values($items) as $index => $item) {
                $y = $top + ($index * $rowHeight);
                $value = $item['value'] === null ? null : (float) $item['value'];
                $ratio = $value === null || $max <= 0 ? 0 : min(1, max(0, $value / $max));
                $barWidth = (int) round($ratio * $barMax);

                $this->text(
                    $image,
                    9.5,
                    24,
                    $y + 16,
                    $colors['ink'],
                    $this->truncate((string) $item['label'], 42)
                );

                imagefilledrectangle($image, $barX, $y + 2, $barX + $barMax, $y + 20, $colors['soft']);
                imagefilledrectangle($image, $barX, $y + 2, $barX + $barWidth, $y + 20, $value !== null && $ratio >= 0.75 ? $colors['gold'] : $colors['blue']);

                $this->text(
                    $image,
                    9.5,
                    $barX + $barMax + 10,
                    $y + 16,
                    $colors['muted'],
                    $value === null ? '—' : number_format($value, $suffix === '%' ? 1 : 2).$suffix
                );
            }

            return 86 + (count($items) * $rowHeight) + 18;
        });
    }

    /**
     * Grouped before/after bars for matched pre/post comparisons.
     *
     * @param  array<int, array{label: string, before: float|int|null, after: float|int|null}>  $items
     */
    public function groupedBarChart(
        string $key,
        string $title,
        array $items,
        float $max = 5
    ): ?string {
        $cacheKey = md5($key.'|'.$title.'|'.$max.'|'.json_encode($items));

        return $this->render($cacheKey, function ($image, array $colors, int $width) use ($title, $items, $max) {
            $this->drawTitle($image, $title, $colors, $width);

            $legendY = 46;
            imagefilledrectangle($image, $width - 250, $legendY, $width - 236, $legendY + 14, $colors['blue']);
            $this->text($image, 9, $width - 228, $legendY + 11, $colors['muted'], 'Before');
            imagefilledrectangle($image, $width - 160, $legendY, $width - 146, $legendY + 14, $colors['gold']);
            $this->text($image, 9, $width - 138, $legendY + 11, $colors['muted'], 'After');

            $top = 86;
            $rowHeight = 46;
            $labelWidth = 310;
            $barX = 340;
            $barMax = $width - $barX - 100;

            if ($items === []) {
                $this->text($image, 11, 28, $top + 12, $colors['muted'], 'No matched pre/post pairs recorded.');
            }

            foreach (array_values($items) as $index => $item) {
                $y = $top + ($index * $rowHeight);
                $before = $item['before'] === null ? null : (float) $item['before'];
                $after = $item['after'] === null ? null : (float) $item['after'];

                $beforeWidth = $before === null || $max <= 0 ? 0 : (int) round(min(1, max(0, $before / $max)) * $barMax);
                $afterWidth = $after === null || $max <= 0 ? 0 : (int) round(min(1, max(0, $after / $max)) * $barMax);

                $this->text(
                    $image,
                    9.5,
                    24,
                    $y + 20,
                    $colors['ink'],
                    $this->truncate((string) $item['label'], 42)
                );

                imagefilledrectangle($image, $barX, $y + 4, $barX + $barMax, $y + 16, $colors['soft']);
                imagefilledrectangle($image, $barX, $y + 4, $barX + $beforeWidth, $y + 16, $colors['blue']);

                imagefilledrectangle($image, $barX, $y + 21, $barX + $barMax, $y + 33, $colors['soft']);
                imagefilledrectangle($image, $barX, $y + 21, $barX + $afterWidth, $y + 33, $colors['gold']);

                $this->text(
                    $image,
                    8.5,
                    $barX + $barMax + 10,
                    $y + 20,
                    $colors['muted'],
                    ($before === null ? '—' : number_format($before, 2))
                );
                $this->text(
                    $image,
                    8.5,
                    $barX + $barMax + 10,
                    $y + 37,
                    $colors['muted'],
                    ($after === null ? '—' : number_format($after, 2))
                );
            }

            return 90 + (count($items) * $rowHeight) + 18;
        }, 980);
    }

    /**
     * @param  callable(mixed, array<string, int>, int): int  $draw
     */
    private function render(string $cacheKey, callable $draw, int $width = 980): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $directory = storage_path('app/time/charts');
        File::ensureDirectoryExists($directory);

        $path = $directory.DIRECTORY_SEPARATOR.$cacheKey.'.png';

        if (is_file($path)) {
            return $path;
        }

        $height = 420;
        $image = imagecreatetruecolor($width, $height);
        imageantialias($image, true);

        $colors = [
            'white' => imagecolorallocate($image, 255, 255, 255),
            'ink' => imagecolorallocate($image, self::NAVY[0], self::NAVY[1], self::NAVY[2]),
            'blue' => imagecolorallocate($image, self::BLUE[0], self::BLUE[1], self::BLUE[2]),
            'gold' => imagecolorallocate($image, self::GOLD[0], self::GOLD[1], self::GOLD[2]),
            'muted' => imagecolorallocate($image, self::MUTED[0], self::MUTED[1], self::MUTED[2]),
            'line' => imagecolorallocate($image, self::LINE[0], self::LINE[1], self::LINE[2]),
            'soft' => imagecolorallocate($image, self::SOFT[0], self::SOFT[1], self::SOFT[2]),
        ];

        imagefill($image, 0, 0, $colors['white']);

        $requiredHeight = $draw($image, $colors, $width);

        // Re-render into the exact height so the PNG has no wasted whitespace.
        imagedestroy($image);
        $image = imagecreatetruecolor($width, max(220, $requiredHeight));
        imageantialias($image, true);
        $colors = [
            'white' => imagecolorallocate($image, 255, 255, 255),
            'ink' => imagecolorallocate($image, self::NAVY[0], self::NAVY[1], self::NAVY[2]),
            'blue' => imagecolorallocate($image, self::BLUE[0], self::BLUE[1], self::BLUE[2]),
            'gold' => imagecolorallocate($image, self::GOLD[0], self::GOLD[1], self::GOLD[2]),
            'muted' => imagecolorallocate($image, self::MUTED[0], self::MUTED[1], self::MUTED[2]),
            'line' => imagecolorallocate($image, self::LINE[0], self::LINE[1], self::LINE[2]),
            'soft' => imagecolorallocate($image, self::SOFT[0], self::SOFT[1], self::SOFT[2]),
        ];
        imagefill($image, 0, 0, $colors['white']);
        $draw($image, $colors, $width);

        imagepng($image, $path);
        imagedestroy($image);

        return $path;
    }

    private function drawTitle(mixed $image, string $title, array $colors, int $width): void
    {
        $this->text($image, 14, 24, 30, $colors['ink'], $this->truncate($title, 80), true);
        imageline($image, 24, 42, $width - 24, 42, $colors['line']);
    }

    private function drawLegendNote(mixed $image, string $note, array $colors, int $width): void
    {
        $this->text($image, 8.5, 24, 62, $colors['muted'], $note);
    }

    private function text(
        mixed $image,
        float $size,
        int $x,
        int $y,
        int $color,
        string $text,
        bool $bold = false
    ): void {
        $font = $this->fontPath($bold);

        if ($font !== null) {
            imagettftext($image, $size, 0, $x, $y, $color, $font, $text);

            return;
        }

        imagestring($image, 3, $x, $y - 12, $text, $color);
    }

    private function fontPath(bool $bold = false): ?string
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

    private function truncate(string $text, int $length): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $length - 3)).'...';
    }
}
