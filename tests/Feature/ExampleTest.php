<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Happy New Year 2027')
            ->assertSee('lembaran baru')
            ->assertSee('images/bg-newyear.jpg', false)
            ->assertSee('images/sticker-bear.gif', false)
            ->assertSee('images/sticker-peek.gif', false)
            ->assertSee('images/sticker-hug.gif', false)
            ->assertSee('https://wa.me/6281224581295', false)
            ->assertSee('Yes')
            ->assertSee('No');
    }
}
