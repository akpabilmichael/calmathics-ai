<?php

namespace App\Models\Peer;

use App\Casts\EncryptedDate;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\ParticipantType;
use App\Enums\Peer\ParticipationStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Enums\Peer\ShsLevel;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use App\Services\Peer\PeerSettings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PeerProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peer_profiles';

    protected $fillable = [
        'user_id',
        'participant_type',
        'display_name',
        'handle',
        'school_id',
        'region_id',
        'shs_level',
        'academic_programme_id',
        'date_of_birth',
        'bio',
        'availability_preferences',
        'participation_status',
        'school_verification_status',
        'school_verified_at',
        'school_verified_by',
        'mentor_status',
        'mentor_headline',
        'mentor_bio',
        'is_accepting_requests',
        'max_mentees',
        'sessions_completed',
        'rating_avg',
        'rating_count',
        'approved_at',
        'suspended_at',
        'points_balance',
        'onboarding_completed_at',
        'last_active_at',
        'settings',
    ];

    protected $casts = [
        'participant_type' => ParticipantType::class,
        'shs_level' => ShsLevel::class,
        'date_of_birth' => EncryptedDate::class,
        'availability_preferences' => 'array',
        'participation_status' => ParticipationStatus::class,
        'school_verification_status' => SchoolVerificationStatus::class,
        'school_verified_at' => 'datetime',
        'mentor_status' => MentorStatus::class,
        'is_accepting_requests' => 'boolean',
        'max_mentees' => 'integer',
        'sessions_completed' => 'integer',
        'rating_avg' => 'decimal:2',
        'rating_count' => 'integer',
        'approved_at' => 'datetime',
        'suspended_at' => 'datetime',
        'points_balance' => 'integer',
        'onboarding_completed_at' => 'datetime',
        'last_active_at' => 'datetime',
        'settings' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(AcademicProgramme::class, 'academic_programme_id');
    }

    public function guardianConsents(): HasMany
    {
        return $this->hasMany(GuardianConsent::class);
    }

    public function activeGuardianConsent(): HasOne
    {
        return $this->hasOne(GuardianConsent::class)
            ->whereNull('revoked_at')
            ->latestOfMany();
    }

    public function subjectInterests(): HasMany
    {
        return $this->hasMany(SubjectInterest::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(
            CurriculumSubject::class,
            'peer_subject_interests',
            'peer_profile_id',
            'curriculum_subject_id'
        )->withTimestamps();
    }

    public function learningNeeds(): HasMany
    {
        return $this->hasMany(LearningNeed::class);
    }

    public function schoolRequests(): HasMany
    {
        return $this->hasMany(SchoolRequest::class);
    }

    public function schoolVerifications(): HasMany
    {
        return $this->hasMany(SchoolVerification::class);
    }

    public function pendingSchoolVerification(): HasOne
    {
        return $this->hasOne(SchoolVerification::class)
            ->where('status', 'pending')
            ->latestOfMany();
    }

    public function mentorApplication(): HasOne
    {
        return $this->hasOne(MentorApplication::class);
    }

    public function mentorSubjects(): HasMany
    {
        return $this->hasMany(MentorSubject::class);
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function mentoringRequestsReceived(): HasMany
    {
        return $this->hasMany(MentoringRequest::class, 'mentor_id', 'user_id');
    }

    public function mentoringRequestsSent(): HasMany
    {
        return $this->hasMany(MentoringRequest::class, 'mentee_id', 'user_id');
    }

    public function mentoringRelationshipsAsMentor(): HasMany
    {
        return $this->hasMany(MentoringRelationship::class, 'mentor_id', 'user_id');
    }

    public function mentoringRelationshipsAsMentee(): HasMany
    {
        return $this->hasMany(MentoringRelationship::class, 'mentee_id', 'user_id');
    }

    public function mentoringSessionsAsMentor(): HasMany
    {
        return $this->hasMany(MentoringSession::class, 'mentor_id', 'user_id');
    }

    public function studyGroupsOwned(): HasMany
    {
        return $this->hasMany(StudyGroup::class, 'owner_id', 'user_id');
    }

    public function studyGroupMemberships(): HasMany
    {
        return $this->hasMany(StudyGroupMember::class, 'user_id', 'user_id');
    }

    public function peerQuestions(): HasMany
    {
        return $this->hasMany(Question::class, 'user_id', 'user_id');
    }

    public function peerAnswers(): HasMany
    {
        return $this->hasMany(Answer::class, 'user_id', 'user_id');
    }

    public function peerComments(): HasMany
    {
        return $this->hasMany(Comment::class, 'user_id', 'user_id');
    }

    public function peerBadgeAwards(): HasMany
    {
        return $this->hasMany(BadgeAward::class, 'user_id', 'user_id');
    }

    public function peerCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'user_id', 'user_id');
    }

    public function peerLearningGoals(): HasMany
    {
        return $this->hasMany(LearningGoal::class, 'user_id', 'user_id');
    }

    public function peerPointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'user_id', 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('participation_status', ParticipationStatus::Active->value);
    }

    public function scopeStudents($query)
    {
        return $query->where('participant_type', ParticipantType::Student->value);
    }

    public function scopeMentors($query)
    {
        return $query->where('mentor_status', MentorStatus::Approved->value);
    }

    public function scopeVerifiedSchool($query)
    {
        return $query->where('school_verification_status', SchoolVerificationStatus::Verified->value);
    }

    public function hasCompletedOnboarding(): bool
    {
        return $this->onboarding_completed_at !== null;
    }

    public function isTeacherSupporter(): bool
    {
        return $this->participant_type === ParticipantType::TeacherSupporter;
    }

    public function isMinor(): bool
    {
        if ($this->isTeacherSupporter()) {
            return false;
        }

        // Fail closed: a student without a readable date of birth is treated
        // as a minor so guardian consent cannot be bypassed by missing data.
        if ($this->age === null) {
            return true;
        }

        return $this->age < app(PeerSettings::class)->guardianConsentAge();
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->display_name)) ?: [];
        $parts = array_values(array_filter($parts));

        if ($parts === []) {
            return 'PL';
        }

        $first = mb_substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? mb_substr($parts[count($parts) - 1], 0, 1) : '';

        return mb_strtoupper($first.$last);
    }

    public function hasActiveGuardianConsent(): bool
    {
        return $this->activeGuardianConsent()->exists();
    }
}
