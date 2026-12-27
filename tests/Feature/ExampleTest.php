<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_home(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('QUẢN LÝ PHÒNG GYM');
    }
}
