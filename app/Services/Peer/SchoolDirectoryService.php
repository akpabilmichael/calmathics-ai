<?php

namespace App\Services\Peer;

use App\Models\Peer\SchoolRequest;
use App\Models\Region;
use App\Models\School;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SchoolDirectoryService
{
    /**
     * Create a school with a stable, unique slug.
     */
    public function create(array $data, ?int $createdBy = null): School
    {
        $region = Region::query()->findOrFail($data['region_id']);

        return School::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name'], $region->code),
            'region_id' => $region->id,
            'district' => $data['district'] ?? null,
            'ownership' => $data['ownership'] ?? null,
            'gender' => $data['gender'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'is_verified' => (bool) ($data['is_verified'] ?? false),
            'created_by' => $createdBy,
        ]);
    }

    /**
     * Resolve an approved school request to a directory entry. If the school
     * already exists in that region, reuse it instead of creating a duplicate.
     */
    public function createFromRequest(SchoolRequest $schoolRequest, ?int $reviewerId = null): School
    {
        $region = $schoolRequest->region ?? $schoolRequest->profile?->region;

        if (! $region) {
            throw ValidationException::withMessages([
                'region_id' => 'This school request has no region. Add a region before approving it.',
            ]);
        }

        $school = School::withTrashed()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($schoolRequest->proposed_name)])
            ->where('region_id', $region->id)
            ->first();

        if ($school) {
            if ($school->trashed()) {
                $school->restore();
            }

            $school->update([
                'is_active' => true,
                'district' => $school->district ?: $schoolRequest->district,
            ]);

            return $school;
        }

        return $this->create([
            'name' => $schoolRequest->proposed_name,
            'region_id' => $region->id,
            'district' => $schoolRequest->district,
            'is_active' => true,
            'is_verified' => false,
        ], $reviewerId);
    }

    public function uniqueSlug(string $name, ?string $regionCode = null): string
    {
        $base = Str::slug($name);

        if ($regionCode) {
            $base .= '-'.mb_strtolower($regionCode);
        }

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
