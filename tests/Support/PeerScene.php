<?php

namespace Tests\Support;

use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\ShsLevel;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Peer\PeerProfile;
use App\Models\Region;
use App\Models\School;
use App\Models\User;

class PeerScene
{
    public function __construct(
        public Region $region,
        public AcademicProgramme $programme,
        public CurriculumSubject $subject,
        public CurriculumSubject $secondSubject,
        public School $school,
        public User $menteeUser,
        public PeerProfile $mentee,
        public User $mentorUser,
        public PeerProfile $mentor
    ) {}

    public static function create(): self
    {
        $region = Region::query()->where('code', 'GA')->firstOrFail();
        $programme = AcademicProgramme::query()->where('slug', 'general_science')->firstOrFail();
        $subject = CurriculumSubject::query()->where('slug', 'physics')->firstOrFail();
        $secondSubject = CurriculumSubject::query()->where('slug', 'core_mathematics')->firstOrFail();
        $school = School::factory()->create(['region_id' => $region->id]);

        $menteeUser = User::factory()->verified()->create(['name' => 'Ama Mentee']);
        $mentee = PeerProfile::factory()->create([
            'user_id' => $menteeUser->id,
            'school_id' => $school->id,
            'region_id' => $region->id,
            'academic_programme_id' => $programme->id,
            'shs_level' => ShsLevel::Shs1,
        ]);
        $mentee->learningNeeds()->create(['curriculum_subject_id' => $subject->id]);

        $mentorUser = User::factory()->verified()->create(['name' => 'Kofi Mentor']);
        $mentor = PeerProfile::factory()->create([
            'user_id' => $mentorUser->id,
            'school_id' => $school->id,
            'region_id' => $region->id,
            'academic_programme_id' => $programme->id,
            'shs_level' => ShsLevel::Shs2,
            'mentor_status' => MentorStatus::Approved,
            'is_accepting_requests' => true,
            'max_mentees' => 3,
            'approved_at' => now(),
            'mentor_headline' => 'Physics peer mentor',
            'mentor_bio' => 'I enjoy explaining motion and forces.',
            'sessions_completed' => 2,
        ]);

        $mentor->mentorSubjects()->create([
            'user_id' => $mentorUser->id,
            'curriculum_subject_id' => $subject->id,
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $mentor->availabilitySlots()->create([
            'user_id' => $mentorUser->id,
            'day_of_week' => 1,
            'start_time' => '16:00',
            'end_time' => '20:00',
            'is_active' => true,
        ]);

        return new self(
            $region,
            $programme,
            $subject,
            $secondSubject,
            $school,
            $menteeUser,
            $mentee,
            $mentorUser,
            $mentor
        );
    }
}
