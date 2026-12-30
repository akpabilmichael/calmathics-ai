<?php

use App\Support\Peer\ContentGuard;

beforeEach(function () {
    $this->guard = new ContentGuard;
});

test('it blocks phone numbers', function () {
    expect($this->guard->reason('Call me on 024 123 4567'))->not->toBeNull()
        ->and($this->guard->reason('+233 24 123 4567'))->not->toBeNull();
});

test('it blocks email addresses', function () {
    expect($this->guard->reason('Email me at ama@example.com'))->not->toBeNull();
});

test('it blocks non-calmathics links', function () {
    expect($this->guard->reason('See https://example.com/notes'))->not->toBeNull()
        ->and($this->guard->reason('Visit www.somewhere.com'))->not->toBeNull();
});

test('it allows calmathics links', function () {
    expect($this->guard->reason('Use https://calmathics.com/toolkit for the guide'))->toBeNull()
        ->and($this->guard->reason('Try www.calmathics.com'))->toBeNull();
});

test('it blocks social handles', function () {
    expect($this->guard->reason('Message me on WhatsApp'))->not->toBeNull()
        ->and($this->guard->reason('Find me @ama_maths'))->not->toBeNull();
});

test('it allows ordinary academic text', function () {
    expect($this->guard->reason('Solve 2x + 3 = 7 and explain each step.'))->toBeNull()
        ->and($this->guard->isSafe('I need help with motion and forces.'))->toBeTrue();
});
