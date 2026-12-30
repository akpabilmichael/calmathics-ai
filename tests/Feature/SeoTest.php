<?php

test('the home page exposes search and social metadata', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('EducationalOrganization', false)
        ->assertSee('WASSCE Mathematics', false);
});

test('the sitemap lists the public pages as xml', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
        ->assertSee(route('home'), false)
        ->assertSee(route('learning-resources'), false)
        ->assertSee(route('toolkit'), false)
        ->assertSee(route('peer.landing'), false);
});

test('robots.txt points search engines to the sitemap', function () {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)
        ->toContain('User-agent: *')
        ->toContain('Sitemap: https://calmathics.com/sitemap.xml');
});

test('private pages are marked noindex', function () {
    $this->get('/checkout')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
});

test('the learning resources page mentions all three resources', function () {
    $this->get('/learning-resources')
        ->assertOk()
        ->assertSee('CalMathics AI')
        ->assertSee('Games')
        ->assertSee('Peer Learning');
});
