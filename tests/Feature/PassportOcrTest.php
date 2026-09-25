<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PassportOcrTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);
    }

    public function test_unauthenticated_user_cannot_scan(): void
    {
        $response = $this->postJson(route('candidates.passport-ocr'));

        $response->assertStatus(401);
    }

    public function test_requires_image_file(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('candidates.passport-ocr'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['passport_image']);
    }

    public function test_returns_setup_required_when_no_api_key_configured(): void
    {
        Config::set('services.gemini.api_key', null);
        Config::set('services.google_vision.api_key', null);
        Config::set('services.openai.api_key', null);

        $file = UploadedFile::fake()->image('passport.jpg', 800, 600);

        $response = $this->actingAs($this->user)->postJson(route('candidates.passport-ocr'), [
            'passport_image' => $file,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'requires_setup' => true,
            ]);
    }

    public function test_extracts_passport_data_using_gemini_vision(): void
    {
        Config::set('services.gemini.api_key', 'test-gemini-key');
        Config::set('services.google_vision.api_key', null);
        Config::set('services.openai.api_key', null);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'first_name' => 'Ram',
                                        'middle_name' => 'Bahadur',
                                        'last_name' => 'Shrestha',
                                        'passport_number' => 'PA0123456',
                                        'date_of_birth' => '1995-05-15',
                                        'gender' => 'male',
                                        'passport_issue_date' => '2020-01-10',
                                        'passport_expiry_date' => '2030-01-09',
                                        'passport_issue_place' => 'Kathmandu',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('passport.jpg', 800, 600);

        $response = $this->actingAs($this->user)->postJson(route('candidates.passport-ocr'), [
            'passport_image' => $file,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'engine' => 'Gemini AI Vision',
                'fields' => [
                    'first_name' => 'Ram',
                    'middle_name' => 'Bahadur',
                    'last_name' => 'Shrestha',
                    'passport_number' => 'PA0123456',
                    'date_of_birth' => '1995-05-15',
                    'gender' => 'male',
                    'passport_issue_date' => '2020-01-10',
                    'passport_expiry_date' => '2030-01-09',
                    'passport_issue_place' => 'Kathmandu',
                ],
            ]);
    }

    public function test_extracts_passport_data_using_google_vision(): void
    {
        Config::set('services.gemini.api_key', null);
        Config::set('services.google_vision.api_key', 'test-vision-key');
        Config::set('services.openai.api_key', null);

        // Standard ICAO TD3 MRZ lines
        // P<NPLSHRESTHA<<RAM<BAHADUR<<<<<<<<<<<<<<<<<<
        // PA01234560NPL9505156M3001095<<<<<<<<<<<<<<02
        $rawText = "PASSPORT\nNEPAL\nP<NPLSHRESTHA<<RAM<BAHADUR<<<<<<<<<<<<<<<<<<\nPA01234560NPL9505156M3001095<<<<<<<<<<<<<<02";

        Http::fake([
            'vision.googleapis.com/*' => Http::response([
                'responses' => [
                    [
                        'textAnnotations' => [
                            [
                                'description' => $rawText,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('passport.jpg', 800, 600);

        $response = $this->actingAs($this->user)->postJson(route('candidates.passport-ocr'), [
            'passport_image' => $file,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'engine' => 'Google Cloud Vision',
                'fields' => [
                    'last_name' => 'Shrestha',
                    'first_name' => 'Ram',
                    'middle_name' => 'Bahadur',
                    'passport_number' => 'PA0123456',
                    'date_of_birth' => '1995-05-15',
                    'gender' => 'male',
                    'passport_expiry_date' => '2030-01-09',
                ],
            ]);
    }
}
