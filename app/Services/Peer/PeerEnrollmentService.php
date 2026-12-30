<?php

namespace App\Services\Peer;

use App\Enums\Peer\ParticipantType;
use App\Enums\Peer\ParticipationStatus;
use App\Enums\Peer\SchoolRequestStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolRequest;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeerEnrollmentService
{
    public function __construct(
        protected AgePolicy $agePolicy,
        protected GuardianConsentService $consentService
    ) {}

    public function enroll(User $user, array $data): PeerProfile
    {
        return DB::transaction(function () use ($user, $data) {
            if ($user->role === 'admin') {
                throw ValidationException::withMessages([
                    'profile' => 'Administrator accounts cannot join Peer Learning as participants.',
                ]);
            }

            if (PeerProfile::withTrashed()->where('user_id', $user->id)->exists()) {
                throw ValidationException::withMessages([
                    'profile' => 'You have already joined Peer Learning.',
                ]);
            }

            $isTeacher = $user->role === 'teacher';
            $participantType = $isTeacher
                ? ParticipantType::TeacherSupporter
                : ParticipantType::Student;

            $school = null;

            if (! empty($data['school_id'])) {
                $school = School::query()->active()->find($data['school_id']);

                if (! $school) {
                    throw ValidationException::withMessages([
                        'school_id' => 'Please choose a school from the list.',
                    ]);
                }
            }

            $regionId = $school?->region_id ?? ($data['region_id'] ?? null);
            $dateOfBirth = $isTeacher ? null : ($data['date_of_birth'] ?? null);
            $isMinor = ! $isTeacher && $this->agePolicy->isMinor($dateOfBirth);

            $profile = PeerProfile::create([
                'user_id' => $user->id,
                'participant_type' => $participantType,
                'display_name' => $data['display_name'],
                'handle' => $data['handle'],
                'school_id' => $school?->id,
                'region_id' => $regionId,
                'shs_level' => $isTeacher ? null : ($data['shs_level'] ?? null),
                'academic_programme_id' => $isTeacher ? null : ($data['academic_programme_id'] ?? null),
                'date_of_birth' => $dateOfBirth,
                'bio' => $data['bio'] ?? null,
                'availability_preferences' => $this->availability($data),
                'participation_status' => $isMinor
                    ? ParticipationStatus::PendingConsent
                    : ParticipationStatus::Active,
                'school_verification_status' => SchoolVerificationStatus::Unverified,
                'onboarding_completed_at' => now(),
                'last_active_at' => now(),
            ]);

            $this->storeSubjects($profile, $data);

            if ($isMinor) {
                $this->consentService->record($profile, [
                    'guardian_name' => $data['guardian_name'],
                    'guardian_relationship' => $data['guardian_relationship'],
                    'guardian_contact' => $data['guardian_contact'],
                ]);
            }

            if (! empty($data['request_school'])) {
                SchoolRequest::create([
                    'user_id' => $user->id,
                    'peer_profile_id' => $profile->id,
                    'proposed_name' => $data['proposed_school_name'],
                    'region_id' => $data['region_id'] ?? $regionId,
                    'district' => $data['proposed_school_district'] ?? null,
                    'status' => SchoolRequestStatus::Pending,
                ]);
            }

            return $profile->fresh([
                'school',
                'region',
                'programme',
                'subjectInterests.subject',
                'learningNeeds.subject',
                'activeGuardianConsent',
            ]);
        });
    }

    protected function storeSubjects(PeerProfile $profile, array $data): void
    {
        $interests = collect($data['subject_interests'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        foreach ($interests as $subjectId) {
            $profile->subjectInterests()->create([
                'curriculum_subject_id' => $subjectId,
            ]);
        }

        $needs = collect($data['learning_needs'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        foreach ($needs as $subjectId) {
            $profile->learningNeeds()->create([
                'curriculum_subject_id' => $subjectId,
            ]);
        }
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
