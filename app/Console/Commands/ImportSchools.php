<?php

namespace App\Console\Commands;

use App\Enums\Peer\SchoolGender;
use App\Enums\Peer\SchoolOwnership;
use App\Models\Region;
use App\Models\School;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportSchools extends Command
{
    protected $signature = 'peer:import-schools
                            {file : Path to a CSV file with school name and region}
                            {--dry-run : Validate the file without writing schools}';

    protected $description = 'Import Senior High Schools into the Peer Learning school directory';

    public function handle(): int
    {
        $path = (string) $this->argument('file');

        if (! is_file($path)) {
            $path = base_path($path);
        }

        if (! is_file($path) || ! is_readable($path)) {
            $this->error('The CSV file could not be found or read: '.$this->argument('file'));

            return self::FAILURE;
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            $this->error('The CSV file could not be opened.');

            return self::FAILURE;
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            fclose($handle);
            $this->error('The CSV file is empty.');

            return self::FAILURE;
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $columns = array_map(fn ($value) => mb_strtolower(trim((string) $value)), $header);

        $required = ['name'];
        foreach ($required as $column) {
            if (! in_array($column, $columns, true)) {
                fclose($handle);
                $this->error("Missing required column: {$column}.");

                return self::FAILURE;
            }
        }

        if (! in_array('region', $columns, true) && ! in_array('region_code', $columns, true)) {
            fclose($handle);
            $this->error('The CSV must include a "region" or "region_code" column.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $created = 0;
        $duplicates = 0;
        $invalid = 0;
        $rowNumber = 1;
        $seen = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if ($row === [null] || $row === []) {
                continue;
            }

            $data = [];
            foreach ($columns as $index => $column) {
                $data[$column] = trim((string) ($row[$index] ?? ''));
            }

            $name = $data['name'] ?? '';
            $regionName = $data['region'] ?? '';
            $regionCode = $data['region_code'] ?? '';

            if ($name === '' || ($regionName === '' && $regionCode === '')) {
                $this->warn("Row {$rowNumber}: skipped because the school name or region is missing.");
                $invalid++;

                continue;
            }

            $region = null;

            if ($regionCode !== '') {
                $region = Region::query()
                    ->whereRaw('LOWER(code) = ?', [mb_strtolower($regionCode)])
                    ->first();
            }

            if (! $region && $regionName !== '') {
                $region = Region::query()
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($regionName)])
                    ->first();
            }

            if (! $region) {
                $this->warn("Row {$rowNumber}: region not found for \"{$name}\". Seed regions first.");
                $invalid++;

                continue;
            }

            $key = mb_strtolower($name).'|'.$region->id;

            if (isset($seen[$key])) {
                $duplicates++;

                continue;
            }

            $seen[$key] = true;

            $exists = School::withTrashed()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->where('region_id', $region->id)
                ->exists();

            if ($exists) {
                $duplicates++;

                continue;
            }

            $ownership = null;
            if (($data['ownership'] ?? '') !== '') {
                $ownership = SchoolOwnership::tryFrom(mb_strtolower($data['ownership']));
            }

            $gender = null;
            if (($data['gender'] ?? '') !== '') {
                $gender = SchoolGender::tryFrom(mb_strtolower($data['gender']));
            }

            if ($dryRun) {
                $created++;

                continue;
            }

            School::create([
                'name' => Str::limit($name, 255, ''),
                'slug' => $this->uniqueSlug($name, $region->code),
                'region_id' => $region->id,
                'district' => ($data['district'] ?? '') !== '' ? Str::limit($data['district'], 255, '') : null,
                'ownership' => $ownership?->value,
                'gender' => $gender?->value,
                'is_active' => true,
                'is_verified' => true,
            ]);

            $created++;
        }

        fclose($handle);

        $this->info(($dryRun ? 'Dry run complete. ' : 'Import complete. ')
            ."{$created} school(s) ".($dryRun ? 'would be created' : 'created')
            .", {$duplicates} duplicate(s) skipped, {$invalid} invalid row(s).");

        return self::SUCCESS;
    }

    protected function uniqueSlug(string $name, string $regionCode): string
    {
        $base = Str::slug($name).'-'.mb_strtolower($regionCode);
        $base = $base !== '' ? $base : 'school';
        $slug = $base;
        $suffix = 2;

        while (School::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
