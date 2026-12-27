<?php

namespace Tests\Feature;

use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Unit::query()->create([
            'code' => 'yayasan',
            'domain' => 'darulmaarif.biz.id',
            'name' => 'Yayasan Darul Maarif',
            'scope' => 'foundation',
            'theme_color' => '#166534',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
