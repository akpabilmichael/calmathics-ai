<?php

namespace Tests\Feature\Auth;

test('the email registration route redirects to phone registration', function () {
    $this->get('/register')->assertRedirect('/register/phone');
});

test('registration screen can be rendered', function () {
    $response = $this->get('/register/phone');

    $response
        ->assertOk()
        ->assertSee('Create your account')
        ->assertSee('I agree to the');
});
