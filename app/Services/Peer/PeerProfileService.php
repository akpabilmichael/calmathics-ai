<?php

namespace App\Services\Peer;

use App\Enums\Peer\SchoolRequestStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Enums\Peer\VerificationStatus;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\SchoolVerification;
use App\Models\School;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PeerProfileService
{
    public function update(PeerProfile $profile, array $data): PeerProfile
    {
        return DB::transaction(function () use ($profile, $data) {
            $school = null;

            if (! empty($data['school_id'])) {
                $school = School::query()->active()->find($data['school_id']);

                if (! $school) {
                    throw ValidationException::withMessages([
                        'school_id' => 'Please choose a school from the list.',
                    ]);
                }
            }

            $schoolChanged = (int) $profile->school_id !== (int) ($school?->id ?? 0);
            $regionId = $school?->region_id ?? ($data['region_id'] ?? $profile->region_id);

            $attributes = [
                'display_name' => $data['display_name'],
                'bio' => $data['bio'] ?? null,
                'school_id' => $school?->id,
                'region_id' => $regionId,
                'shs_level' => $profile->isTeacherSupporter()
                    ? null
                    : ($data['shs_level'] ?? $profile->shs_level),
                'academic_programme_id' => $profile->isTeacherSupporter()
                    ? null
                    : ($data['academic_programme_id'] ?? null),
                'availability_preferences' => $this->availability($data),
                'last_active_at' => now(),
            ];

            if ($schoolChanged) {
                $attributes['school_verification_status'] = SchoolVerificationStatus::Unverified;
                $attributes['school_verified_at'] = null;
                $attributes['school_verified_by'] = null;

                $profile->schoolVerifications()
                    ->where('status', VerificationStatus::Pending->value)
                    ->update([
                        'status' => VerificationStatus::Rejected->value,
                        'reviewed_at' => now(),
                        'review_notes' => 'Closed automatically because the student changed school. A new document is required.',
                    ]);
            }

            $profile->update($attributes);

            return $profile->fresh(['school', 'region', 'programme']);
        });
    }

    public function syncSubjects(PeerProfile $profile, array $interestIds, array $needIds): void
    {
        DB::transaction(function () use ($profile, $interestIds, $needIds) {
            $interestIds = collect($interestIds)->map(fn ($id) => (int) $id)->unique()->values();
            $needIds = collect($needIds)->map(fn ($id) => (int) $id)->unique()->values();

            $profile->subjectInterests()
                ->whereNotIn('curriculum_subject_id', $interestIds->all())
                ->delete();

            foreach ($interestIds as $subjectId) {
                $profile->subjectInterests()->firstOrCreate([
                    'curriculum_subject_id' => $subjectId,
                ]);
            }

            $profile->learningNeeds()
                ->whereNotIn('curriculum_subject_id', $needIds->all())
                ->delete();

            foreach ($needIds as $subjectId) {
                $profile->learningNeeds()->firstOrCreate([
                    'curriculum_subject_id' => $subjectId,
                ]);
            }

            $profile->forceFill(['last_active_at' => now()])->save();
        });
    }

    public function requestSchool(PeerProfile $profile, array $data): SchoolRequest
    {
        $name = trim((string) $data['proposed_name']);

        $duplicate = $profile->schoolRequests()
            ->where('status', SchoolRequestStatus::Pending->value)
            ->whereRaw('LOWER(proposed_name) = ?', [mb_strtolower($name)])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'proposed_name' => 'You already have a pending request for this school.',
            ]);
        }

        return SchoolRequest::create([
            'user_id' => $profile->user_id,
            'peer_profile_id' => $profile->id,
            'proposed_name' => $name,
            'region_id' => $data['region_id'] ?? $profile->region_id,
            'district' => $data['district'] ?? null,
            'status' => SchoolRequestStatus::Pending,
        ]);
    }

    public function submitVerification(PeerProfile $profile, UploadedFile $file, string $method = 'document'): SchoolVerification
    {
        if (! $profile->school_id) {
            throw ValidationException::withMessages([
                'evidence' => 'Link your school before requesting school verification.',
            ]);
        }

        if ($profile->schoolVerifications()->where('status', VerificationStatus::Pending->value)->exists()) {
            throw ValidationException::withMessages([
                'evidence' => 'You already have a school verification under review.',
            ]);
        }

        return DB::transaction(function () use ($profile, $file, $method) {
            $extension = mb_strtolower($file->extension() ?: 'pdf');
            $filename = Str::uuid()->toString().'.'.$extension;
            $directory = trim((string) config('peer.verification_path', 'peer/verifications'), '/')
                .'/'.$profile->user_id;

            $path = Storage::disk(config('peer.verification_disk', 'local'))
                ->putFileAs($directory, $file, $filename);

            if (! $path) {
                throw ValidationException::withMessages([
                    'evidence' => 'We could not store that document. Please try again.',
                ]);
            }

            $verification = SchoolVerification::create([
                'peer_profile_id' => $profile->id,
                'user_id' => $profile->user_id,
                'school_id' => $profile->school_id,
                'method' => $method,
                'evidence_path' => $path,
                'original_filename' => Str::limit($file->getClientOriginalName(), 250, ''),
                'status' => VerificationStatus::Pending,
            ]);

            $profile->update([
                'school_verification_status' => SchoolVerificationStatus::Pending,
                'last_active_at' => now(),
            ]);

            return $verification;
        });
    }

    protected function availability(array $data): ?array
    {
        $days = array_values(array_intersect(
            (array) ($data['availability_days'] ?? []),
            array_keys(config('peer.availability.days', []))
        ));

        $times = array_values(array_intersect(
            (array) ($data['availability_times'] ?? []),
            array_keys(config('peer.availability.times', []))
        ));

        if ($days === [] && $times === []) {
            return null;
        }

        return ['days' => $days, 'times' => $times];
    }
}
