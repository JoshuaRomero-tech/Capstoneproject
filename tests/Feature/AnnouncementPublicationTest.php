<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementPublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_day_announcement_is_visible_on_the_public_home_page(): void
    {
        $user = User::factory()->create();
        $today = now()->toDateString();
        $content = str_repeat('Vaccination details for residents and pets. ', 8);

        Announcement::create([
            'posted_by' => $user->id,
            'title' => 'Barangay Pet Vaccination',
            'content' => $content,
            'priority' => 'Normal',
            'is_active' => true,
            'publish_date' => $today,
            'expiry_date' => $today,
        ]);

        Announcement::create([
            'posted_by' => $user->id,
            'title' => 'Future announcement',
            'content' => 'This notice is not yet published.',
            'priority' => 'Normal',
            'is_active' => true,
            'publish_date' => now()->addDay()->toDateString(),
        ]);

        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Barangay Pet Vaccination')
            ->assertSee('<details', false)
            ->assertSee($content)
            ->assertDontSee('Future announcement');

        $this->assertSame(1, preg_match('/<summary\b[^>]*>(.*?)<\/summary>/s', $response->getContent(), $summary));
        $this->assertSame('Barangay Pet Vaccination', trim(strip_tags($summary[1])));
    }
}
