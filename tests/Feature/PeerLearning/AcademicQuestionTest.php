<?php

use App\Enums\Peer\DiscussionType;
use App\Enums\Peer\QuestionStatus;
use App\Models\Peer\Answer;
use App\Models\Peer\Comment;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();
});

function peerQuestion(PeerScene $scene): Question
{
    return Question::create([
        'user_id' => $scene->menteeUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'title' => 'How do I resolve forces on an incline?',
        'body' => 'I understand the free-body diagram but I am stuck on the components.',
        'status' => QuestionStatus::Open,
    ]);
}

test('a student can ask a public question without choosing a subject', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'body' => 'How do I resolve forces on an incline? I am stuck on the components.',
        ])
        ->assertRedirect();

    $question = Question::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($question->status)->toBe(QuestionStatus::Open)
        ->and($question->curriculum_subject_id)->toBeNull()
        ->and($question->title)->toContain('How do I resolve forces')
        ->and($question->body)->toContain('stuck on the components');
});

test('students can share thoughts and motivation as well as questions', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'type' => 'thought',
            'body' => 'I finally understand how to balance chemical equations.',
        ])
        ->assertRedirect();

    $thought = Question::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($thought->type)->toBe(DiscussionType::Thought)
        ->and($thought->isQuestion())->toBeFalse();

    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.questions.store'), [
            'type' => 'motivation',
            'body' => 'Keep going. One past question at a time.',
        ])
        ->assertRedirect();

    expect(Question::query()
        ->where('user_id', $this->scene->mentorUser->id)
        ->where('type', DiscussionType::Motivation->value)
        ->exists())->toBeTrue();
});

test('a student can add a picture to a public post', function () {
    Storage::fake('local');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'type' => 'thought',
            'body' => 'My revision notes for this week.',
            'image' => UploadedFile::fake()->image('revision-notes.jpg', 900, 700),
        ])
        ->assertRedirect();

    $post = Question::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($post->image_path)->not->toBeNull()
        ->and($post->imageUrl())->not->toBeNull();

    Storage::disk('local')->assertExists($post->image_path);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.questions.show', $post))
        ->assertOk()
        ->assertSee($post->imageUrl(), false);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.questions.image', $post))
        ->assertOk();
});

test('a post can be picture only but must contain text or a picture', function () {
    Storage::fake('local');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'type' => 'motivation',
        ])
        ->assertSessionHasErrors('body');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'type' => 'motivation',
            'image' => UploadedFile::fake()->image('notice.jpg', 600, 600),
        ])
        ->assertRedirect();

    expect(Question::query()
        ->where('user_id', $this->scene->menteeUser->id)
        ->whereNotNull('image_path')
        ->exists())->toBeTrue();
});

test('non image files are rejected for public posts', function () {
    Storage::fake('local');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.store'), [
            'type' => 'thought',
            'body' => 'A note.',
            'image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('image');
});

test('the public feed can be filtered by post type', function () {
    Question::create([
        'user_id' => $this->scene->menteeUser->id,
        'title' => 'A question post',
        'type' => DiscussionType::Question,
        'body' => 'How do I solve this question?',
        'status' => QuestionStatus::Open,
    ]);

    Question::create([
        'user_id' => $this->scene->mentorUser->id,
        'title' => 'A motivation post',
        'type' => DiscussionType::Motivation,
        'body' => 'You can do this. Keep practising.',
        'status' => QuestionStatus::Open,
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.questions.index', ['type' => 'motivation']))
        ->assertOk()
        ->assertSee('You can do this. Keep practising.')
        ->assertDontSee('How do I solve this question?');
});

test('any registered CalMathics account can ask and answer a public question', function () {
    $asker = User::factory()->verified()->create();
    $answerer = User::factory()->verified()->create();

    $this->actingAs($asker)
        ->post(route('peer.questions.store'), [
            'body' => 'Can someone explain the quadratic formula?',
        ])
        ->assertRedirect();

    $question = Question::query()->where('user_id', $asker->id)->firstOrFail();

    $this->actingAs($answerer)
        ->post(route('peer.questions.answers.store', $question), [
            'body' => 'It gives the roots of ax² + bx + c = 0.',
        ])
        ->assertRedirect();

    expect($question->fresh()->answers_count)->toBe(1)
        ->and(Answer::query()->where('peer_question_id', $question->id)->count())->toBe(1);
});

test('a peer can answer a question and the asker can accept it', function () {
    $question = peerQuestion($this->scene);

    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.questions.answers.store', $question), [
            'body' => 'Resolve the weight into components parallel and perpendicular to the plane.',
        ])
        ->assertRedirect();

    $answer = Answer::query()->where('peer_question_id', $question->id)->firstOrFail();

    expect($answer->user_id)->toBe($this->scene->mentorUser->id)
        ->and($question->fresh()->answers_count)->toBe(1);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.questions.answers.accept', [$question, $answer]))
        ->assertRedirect();

    expect($answer->fresh()->is_accepted)->toBeTrue()
        ->and($question->fresh()->status)->toBe(QuestionStatus::Resolved);
});

test('a student cannot answer their own question', function () {
    $question = peerQuestion($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.questions.answers.store', $question), [
            'body' => 'I am answering my own question.',
        ])
        ->assertSessionHasErrors('answer');
});

test('students can agree and disagree with an answer', function () {
    $question = peerQuestion($this->scene);

    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'Use components along and perpendicular to the plane.',
        'status' => 'visible',
    ]);
    $question->increment('answers_count');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.answers.rate', $answer), ['vote' => 'agree'])
        ->assertRedirect();

    expect($answer->fresh()->helpful_count)->toBe(1)
        ->and($answer->fresh()->disagree_count)->toBe(0);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.answers.rate', $answer), ['vote' => 'disagree'])
        ->assertRedirect();

    expect($answer->fresh()->helpful_count)->toBe(0)
        ->and($answer->fresh()->disagree_count)->toBe(1);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.answers.rate', $answer), ['vote' => 'disagree'])
        ->assertRedirect();

    expect($answer->fresh()->helpful_count)->toBe(0)
        ->and($answer->fresh()->disagree_count)->toBe(0);
});

test('a student cannot rate their own answer', function () {
    $question = peerQuestion($this->scene);
    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'My own answer.',
        'status' => 'visible',
    ]);

    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.answers.rate', $answer), ['vote' => 'agree'])
        ->assertForbidden();
});

test('answers can be commented on and reported', function () {
    $question = peerQuestion($this->scene);
    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'Resolve the weight first.',
        'status' => 'visible',
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.comments.store'), [
            'commentable_type' => 'answer',
            'commentable_id' => $answer->id,
            'body' => 'Does this also work when the plane is frictionless?',
        ])
        ->assertRedirect();

    $comment = Comment::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($comment->body)->toBe('Does this also work when the plane is frictionless?');

    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.reports.store'), [
            'reportable_type' => 'comment',
            'reportable_id' => $comment->id,
            'category' => 'other',
            'details' => 'Please review this comment.',
        ])
        ->assertRedirect();

    expect(Report::query()->where('reportable_id', $comment->id)->exists())->toBeTrue();
});

test('questions and answers can be reported', function () {
    $question = peerQuestion($this->scene);
    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'An answer that will be reported.',
        'status' => 'visible',
    ]);

    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.reports.store'), [
            'reportable_type' => 'question',
            'reportable_id' => $question->id,
            'category' => 'other',
            'details' => 'Please review this question.',
        ])
        ->assertRedirect();

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.reports.store'), [
            'reportable_type' => 'answer',
            'reportable_id' => $answer->id,
            'category' => 'inappropriate_content',
            'details' => 'Please review this answer.',
        ])
        ->assertRedirect();

    expect(Report::query()->where('reportable_type', Question::class)->where('reportable_id', $question->id)->exists())->toBeTrue()
        ->and(Report::query()->where('reportable_type', Answer::class)->where('reportable_id', $answer->id)->exists())->toBeTrue();
});

test('only the asker can accept an answer', function () {
    $question = peerQuestion($this->scene);
    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'Resolve the weight first.',
        'status' => 'visible',
    ]);

    $other = User::factory()->verified()->create();
    PeerProfile::factory()->create(['user_id' => $other->id, 'region_id' => $this->scene->region->id]);

    $this->actingAs($other)
        ->patch(route('peer.questions.answers.accept', [$question, $answer]))
        ->assertForbidden();
});

test('the asker can close and reopen a question', function () {
    $question = peerQuestion($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.questions.close', $question), ['status' => 'closed'])
        ->assertRedirect();

    expect($question->fresh()->status)->toBe(QuestionStatus::Closed);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.questions.close', $question), ['status' => 'open'])
        ->assertRedirect();

    expect($question->fresh()->status)->toBe(QuestionStatus::Open);
});

test('public discussion pages render with the ask form on the index', function () {
    $question = peerQuestion($this->scene);
    Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'Resolve the weight into components.',
        'status' => 'visible',
    ]);
    $question->increment('answers_count');

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.questions.index'))
        ->assertOk()
        ->assertSee('Public Discussions')
        ->assertSee('Ask a question')
        ->assertSee('Share a thought')
        ->assertSee('Add picture');

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.questions.show', $question))
        ->assertOk()
        ->assertSee($question->body)
        ->assertSee('Resolve the weight into components.')
        ->assertSee('Agree');
});

test('an admin can moderate a question and its answer', function () {
    $question = peerQuestion($this->scene);
    $answer = Answer::create([
        'peer_question_id' => $question->id,
        'user_id' => $this->scene->mentorUser->id,
        'body' => 'An answer that may need moderation.',
        'status' => 'visible',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.peer.questions.show', $question))
        ->assertOk()
        ->assertSee($question->title);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.questions.moderate', $question), [
            'decision' => 'hide',
            'reason' => 'Contains inappropriate content.',
        ])
        ->assertRedirect();

    expect($question->fresh()->status)->toBe(QuestionStatus::Hidden);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.questions.answers.moderate', [$question, $answer]), [
            'action' => 'hide',
        ])
        ->assertRedirect();

    expect($answer->fresh()->status->value)->toBe('hidden');
});
