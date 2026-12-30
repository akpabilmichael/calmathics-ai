<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Peer\Answer;
use App\Models\Peer\AnswerVote;
use App\Models\Peer\AvailabilitySlot;
use App\Models\Peer\BadgeAward;
use App\Models\Peer\Certificate;
use App\Models\Peer\Comment;
use App\Models\Peer\LearningGoal;
use App\Models\Peer\PointTransaction;
use App\Models\Peer\ProgressEvent;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringRequest;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\MentorSubject;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\Peer\Resource;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\SchoolVerification;
use App\Models\Peer\SessionMessage;
use App\Models\Peer\SessionParticipant;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupMember;
use App\Models\Peer\StudyGroupPost;
use App\Models\Time\TimeReport;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'school_name',
        'avatar_path',
        'email',
        'role',
        'password',
        'phone',
        'country_code',
        'dial_code',
        'phone_verified_at',
        'registration_source',
        'last_login_at',
        'last_activity_at',
        'games_played',
        'games_won',
        'games_lost',
        'challenges_sent',
        'challenges_received',
        'challenges_won',
        'challenges_lost',
        'best_score',
        'weak_areas',
        'strengths',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'password' => 'hashed',
            'weak_areas' => 'array',
            'strengths' => 'array',
        ];
    }

    public function usageLogs()
    {
        return $this->hasMany(UsageLog::class);
    }

    public function getFullPhoneAttribute()
    {
        if ($this->phone) {
            return $this->dial_code.$this->phone;
        }

        return null;
    }

    /**
     * URL to the user's profile picture, or null when none is set.
     */
    public function avatarUrl(): ?string
    {
        return $this->avatar_path
            ? route('profile.avatar').'?v='.md5($this->avatar_path)
            : null;
    }

    public function peerProfile(): HasOne
    {
        return $this->hasOne(PeerProfile::class);
    }

    public function peerSchoolRequests(): HasMany
    {
        return $this->hasMany(SchoolRequest::class);
    }

    public function peerSchoolVerifications(): HasMany
    {
        return $this->hasMany(SchoolVerification::class);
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
        return $this->hasMany(MentoringRequest::class, 'mentor_id');
    }

    public function mentoringRequestsSent(): HasMany
    {
        return $this->hasMany(MentoringRequest::class, 'mentee_id');
    }

    public function mentoringRelationshipsAsMentor(): HasMany
    {
        return $this->hasMany(MentoringRelationship::class, 'mentor_id');
    }

    public function mentoringRelationshipsAsMentee(): HasMany
    {
        return $this->hasMany(MentoringRelationship::class, 'mentee_id');
    }

    public function mentoringSessionsAsMentor(): HasMany
    {
        return $this->hasMany(MentoringSession::class, 'mentor_id');
    }

    public function sessionParticipations(): HasMany
    {
        return $this->hasMany(SessionParticipant::class);
    }

    public function sessionMessages(): HasMany
    {
        return $this->hasMany(SessionMessage::class, 'sender_id');
    }

    public function peerReportsMade(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function peerReportsAgainst(): HasMany
    {
        return $this->hasMany(Report::class, 'reported_user_id');
    }

    public function studyGroupsOwned(): HasMany
    {
        return $this->hasMany(StudyGroup::class, 'owner_id');
    }

    public function studyGroupMemberships(): HasMany
    {
        return $this->hasMany(StudyGroupMember::class);
    }

    public function studyGroupPosts(): HasMany
    {
        return $this->hasMany(StudyGroupPost::class, 'author_id');
    }

    public function peerQuestions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function peerAnswers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function peerAnswerVotes(): HasMany
    {
        return $this->hasMany(AnswerVote::class);
    }

    public function peerComments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function peerResourcesCreated(): HasMany
    {
        return $this->hasMany(Resource::class, 'created_by');
    }

    public function peerPointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class);
    }

    public function peerBadgeAwards(): HasMany
    {
        return $this->hasMany(BadgeAward::class);
    }

    public function peerCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function peerLearningGoals(): HasMany
    {
        return $this->hasMany(LearningGoal::class);
    }

    public function peerProgressEvents(): HasMany
    {
        return $this->hasMany(ProgressEvent::class);
    }

    public function isTimeManager(): bool
    {
        return in_array($this->role, ['admin', 'coordinator'], true);
    }

    public function timeReportsCreated(): HasMany
    {
        return $this->hasMany(TimeReport::class, 'created_by');
    }

    public function timeReportsReviewed(): HasMany
    {
        return $this->hasMany(TimeReport::class, 'ai_reviewed_by');
    }
}
