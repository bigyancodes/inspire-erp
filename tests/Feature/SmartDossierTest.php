<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\DocumentType;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SmartDossierTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Demand $demand;

    protected DemandJob $demandJob;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->seed(MasterDataSeeder::class);

        $this->user = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);
        $country = Country::first();
        $company = Company::factory()->create(['country_id' => $country->id]);
        $this->demand = Demand::factory()->create([
            'country_id' => $country->id,
            'company_id' => $company->id,
        ]);
        $this->demandJob = DemandJob::factory()->create(['demand_id' => $this->demand->id]);
    }

    private function geminiResponse(array $classification): array
    {
        return [
            'candidates' => [
                ['content' => ['parts' => [['text' => json_encode($classification)]]]],
            ],
        ];
    }

    public function test_guest_cannot_scan_dossier(): void
    {
        $response = $this->postJson(route('candidates.smart-dossier-scan'));
        $response->assertUnauthorized();
    }

    public function test_scan_dossier_validates_required_files(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), []);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('files');
    }

    public function test_scan_dossier_processes_pdf_and_image_files_with_ai(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'document_type' => 'medical_report',
                                        'confidence' => 0.99,
                                        'summary' => 'GAMCA Medical Fitness Certificate - FIT',
                                        'expiry_date' => '2027-05-20',
                                        'status' => 'FIT',
                                        'candidate_details' => [
                                            'first_name' => 'Surya',
                                            'middle_name' => 'Narayan',
                                            'last_name' => 'Mandal',
                                            'passport_number' => '11020768',
                                            'medical_status' => 'fit',
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $pdfFile = UploadedFile::fake()->create('medical_report.pdf', 150, 'application/pdf');
        $imageFile = UploadedFile::fake()->image('passport_scan.jpg', 800, 600);

        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [$pdfFile, $imageFile],
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'session_token',
            'candidate_fields' => [
                'first_name',
                'last_name',
                'passport_number',
                'medical_status',
            ],
            'documents' => [
                '*' => [
                    'temp_id',
                    'session_token',
                    'original_name',
                    'mime_type',
                    'is_pdf',
                    'file_size',
                    'document_type_id',
                    'document_type_code',
                    'document_type_name',
                    'summary',
                ],
            ],
        ]);

        $this->assertCount(2, $response->json('documents'));
    }

    public function test_candidate_registration_automatically_files_dossier_documents(): void
    {
        $sessionToken = 'test-session-uuid-12345';
        $tempDir = "temp_dossiers/{$sessionToken}";
        Storage::disk('local')->makeDirectory($tempDir);

        $tempFile1 = "tmp_{$sessionToken}_0.pdf";
        $tempFile2 = "tmp_{$sessionToken}_1.jpg";

        Storage::disk('local')->put("{$tempDir}/{$tempFile1}", 'Fake PDF content');
        Storage::disk('local')->put("{$tempDir}/{$tempFile2}", 'Fake image content');

        $passportType = DocumentType::where('code', 'passport')->first();
        $medicalType = DocumentType::where('code', 'medical_report')->first();

        $payload = [
            'first_name' => 'Surya',
            'middle_name' => 'Narayan',
            'last_name' => 'Mandal',
            'gender' => 'male',
            'date_of_birth' => '2000-04-02',
            'passport_number' => '11020768',
            'passport_issue_date' => '2018-07-29',
            'passport_expiry_date' => '2028-07-28',
            'passport_issue_place' => 'Mofa',
            'phone' => null,
            'experience_type' => 'fresher',
            'medical_status' => 'fit',
            'status' => 'registered',
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'dossier_documents' => [
                [
                    'temp_id' => $tempFile1,
                    'session_token' => $sessionToken,
                    'document_type_id' => $passportType->id,
                    'original_name' => 'passport_scan.pdf',
                    'expiry_date' => '2028-07-28',
                ],
                [
                    'temp_id' => $tempFile2,
                    'session_token' => $sessionToken,
                    'document_type_id' => $medicalType->id,
                    'original_name' => 'gamca_report.jpg',
                    'expiry_date' => '2026-12-31',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('candidates.store'), $payload);

        $response->assertSessionHasNoErrors();
        $candidate = Candidate::where('passport_number', '11020768')->first();
        $this->assertNotNull($candidate);

        // Verify documents are filed
        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $passportType->id,
            'original_name' => 'passport_scan.pdf',
            'verification_status' => 'pending',
        ]);

        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $medicalType->id,
            'original_name' => 'gamca_report.jpg',
            'verification_status' => 'pending',
        ]);

        $this->assertEquals(2, $candidate->documents()->count());
        $this->assertEquals('2028-07-28', $candidate->documents()->where('document_type_id', $passportType->id)->first()->expiry_date->format('Y-m-d'));
        $this->assertEquals('2026-12-31', $candidate->documents()->where('document_type_id', $medicalType->id)->first()->expiry_date->format('Y-m-d'));
    }

    public function test_batch_store_files_documents_for_existing_candidate(): void
    {
        $candidate = Candidate::factory()->create([
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
        ]);
        $sessionToken = 'test-session-batch-789';
        $tempDir = "temp_dossiers/{$sessionToken}";
        Storage::disk('local')->makeDirectory($tempDir);

        $tempFile = "tmp_{$sessionToken}_0_page_2.pdf";
        $pageContent = file_get_contents(base_path('tests/Fixtures/dossier_page_2.pdf'));
        Storage::disk('local')->put("{$tempDir}/{$tempFile}", $pageContent);

        $policeType = DocumentType::where('code', 'police_report')->first();

        $response = $this->actingAs($this->user)->post(route('candidates.documents.batch-store', $candidate), [
            'dossier_documents' => [
                [
                    'temp_id' => $tempFile,
                    'session_token' => $sessionToken,
                    'document_type_id' => $policeType->id,
                    'original_name' => 'police_clearance.pdf',
                    'expiry_date' => '2026-06-30',
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $policeType->id,
            'original_name' => 'police_clearance.pdf',
            'verification_status' => 'pending',
        ]);
        $document = $candidate->documents()->where('document_type_id', $policeType->id)->first();
        $this->assertSame($pageContent, Storage::disk('local')->get($document->file_path));
    }

    public function test_batch_store_rejects_temp_file_paths(): void
    {
        $candidate = Candidate::factory()->create([
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
        ]);
        $documentType = DocumentType::where('code', 'passport')->first();

        $response = $this->actingAs($this->user)->post(route('candidates.documents.batch-store', $candidate), [
            'dossier_documents' => [[
                'temp_id' => '../another-candidate.pdf',
                'session_token' => 'test-session',
                'document_type_id' => $documentType->id,
            ]],
        ]);

        $response->assertSessionHasErrors('dossier_documents.0.temp_id');
        $this->assertSame(0, $candidate->documents()->count());
    }

    public function test_scan_dossier_files_real_pdf_pages_and_the_complete_original(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push($this->geminiResponse([
                    'document_type' => 'dossier_bundle',
                    'candidate_details' => [],
                    'pages' => [[
                        'page_number' => 1,
                        'document_type' => 'passport',
                        'summary' => 'Passport page',
                        'expiry_date' => '2028-07-28',
                        'extracted_data' => [
                            'first_name' => 'Surya',
                            'middle_name' => 'Narayan',
                            'last_name' => 'Mandal',
                            'passport_number' => '11020768',
                            'date_of_birth' => '2000-04-02',
                            'passport_issue_date' => '2018-07-29',
                            'passport_expiry_date' => '2028-07-28',
                            'district' => 'Dhanusha',
                        ],
                    ]],
                ]))
                ->push($this->geminiResponse([
                    'document_type' => 'medical_report',
                    'summary' => 'Medical fitness page',
                    'status' => 'FIT',
                    'candidate_details' => [
                        'first_name' => 'Incorrect',
                        'medical_status' => 'fit',
                    ],
                ])),
        ]);

        $fixtureDir = base_path('tests/Fixtures');
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'dossier (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'dossier (Page 2).pdf', 'application/pdf', null, true),
            ],
            'master_files' => [
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'dossier.pdf', 'application/pdf', null, true),
            ],
        ]);

        $response->assertOk();
        $documents = $response->json('documents');
        $this->assertCount(3, $documents);
        $this->assertSame(['passport', 'medical_report', 'complete_dossier'], array_column($documents, 'document_type_code'));
        $this->assertCount(3, array_unique(array_column($documents, 'temp_id')));

        foreach (['dossier_page_1.pdf', 'dossier_page_2.pdf', 'two_page_dossier.pdf'] as $index => $fixtureName) {
            $path = "temp_dossiers/{$response->json('session_token')}/{$documents[$index]['temp_id']}";
            $this->assertSame(file_get_contents("{$fixtureDir}/{$fixtureName}"), Storage::disk('local')->get($path));
        }

        $this->assertSame('Surya', $response->json('candidate_fields.first_name'));
        $this->assertSame('Narayan', $response->json('candidate_fields.middle_name'));
        $this->assertSame('11020768', $response->json('candidate_fields.passport_number'));
        $this->assertSame('2000-04-02', $response->json('candidate_fields.date_of_birth'));
        $this->assertSame('2028-07-28', $response->json('candidate_fields.passport_expiry_date'));
        $this->assertSame('2028-07-28', $documents[0]['expiry_date']);
        $this->assertSame('fit', $response->json('candidate_fields.medical_status'));
    }

    public function test_scan_dossier_rejects_unsplit_multipage_classification(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiResponse([
                'document_type' => 'dossier_bundle',
                'pages' => [
                    ['page_number' => 1, 'document_type' => 'passport'],
                    ['page_number' => 2, 'document_type' => 'medical_report'],
                ],
            ])),
        ]);

        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [new UploadedFile(base_path('tests/Fixtures/two_page_dossier.pdf'), 'dossier.pdf', 'application/pdf', null, true)],
        ]);

        $response->assertUnprocessable();
        $this->assertStringContainsString('separated before classification', $response->json('error'));
    }

    public function test_scan_dossier_classifies_all_split_pages_from_one_master_request(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiResponse([
                'document_type' => 'dossier_bundle',
                'candidate_details' => [],
                'pages' => [
                    [
                        'page_number' => 1,
                        'document_type' => 'passport_bio_page',
                        'summary' => 'Passport bio page',
                        'extracted_data' => ['first_name' => 'Saroj', 'passport_number' => 'PA250822'],
                    ],
                    [
                        'page_number' => 2,
                        'document_type' => 'police_clearance',
                        'summary' => 'Police clearance certificate',
                        'extracted_data' => [],
                    ],
                ],
            ])),
        ]);

        $fixtureDir = base_path('tests/Fixtures');
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'dossier (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'dossier (Page 2).pdf', 'application/pdf', null, true),
            ],
            'master_files' => [
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'dossier.pdf', 'application/pdf', null, true),
            ],
        ]);

        $response->assertOk();
        $this->assertSame(['passport', 'police_report', 'complete_dossier'], array_column($response->json('documents'), 'document_type_code'));
        $this->assertSame('PA250822', $response->json('candidate_fields.passport_number'));
        $this->assertFalse($response->json('documents.0.needs_review'));
        Http::assertSentCount(1);
    }

    public function test_scan_dossier_maps_every_document_type_when_two_masters_have_the_same_name(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push($this->geminiResponse([
                    'document_type' => 'dossier_bundle',
                    'pages' => [
                        ['page_number' => 1, 'document_type' => 'passport', 'extracted_data' => [
                            'first_name' => 'Asha', 'passport_number' => 'PA1234567',
                        ]],
                        ['page_number' => 2, 'document_type' => 'passport_photo', 'extracted_data' => []],
                    ],
                ]))
                ->push($this->geminiResponse([
                    'document_type' => 'dossier_bundle',
                    'pages' => [
                        ['page_number' => 1, 'document_type' => 'police_clearance', 'extracted_data' => []],
                        ['page_number' => 2, 'document_type' => 'medical_report', 'status' => 'FIT', 'extracted_data' => []],
                    ],
                ])),
        ]);

        $fixtureDir = base_path('tests/Fixtures');
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'same (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'same (Page 2).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'same (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'same (Page 2).pdf', 'application/pdf', null, true),
            ],
            'master_files' => [
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'same.pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'same.pdf', 'application/pdf', null, true),
            ],
            'page_sources' => [
                ['master_index' => 0, 'page_number' => 1],
                ['master_index' => 0, 'page_number' => 2],
                ['master_index' => 1, 'page_number' => 1],
                ['master_index' => 1, 'page_number' => 2],
            ],
        ]);

        $response->assertOk();
        $this->assertSame(
            ['passport', 'photo', 'police_report', 'medical_report', 'complete_dossier', 'complete_dossier'],
            array_column($response->json('documents'), 'document_type_code')
        );
        $this->assertSame('PA1234567', $response->json('candidate_fields.passport_number'));
        $this->assertSame('fit', $response->json('candidate_fields.medical_status'));
        Http::assertSentCount(2);
    }

    public function test_batch_upload_keeps_every_new_page_current_and_fills_empty_candidate_fields(): void
    {
        $candidate = Candidate::factory()->create(['passport_number' => 'PA1234567', 'district' => null]);
        $photoType = DocumentType::where('code', 'photo')->firstOrFail();
        $oldPhoto = CandidateDocument::factory()->create([
            'candidate_id' => $candidate->id,
            'document_type_id' => $photoType->id,
            'uploaded_by' => $this->user->id,
            'version' => 1,
            'is_current' => true,
        ]);
        $token = (string) Str::uuid();
        $page = file_get_contents(base_path('tests/Fixtures/dossier_page_1.pdf'));
        Storage::disk('local')->put("temp_dossiers/{$token}/photo_1.pdf", $page);
        Storage::disk('local')->put("temp_dossiers/{$token}/photo_2.pdf", $page);

        $this->actingAs($this->user)->post(route('candidates.documents.batch-store', $candidate), [
            'dossier_documents' => [
                ['temp_id' => 'photo_1.pdf', 'session_token' => $token, 'document_type_id' => $photoType->id, 'original_name' => 'bundle (Page 1).pdf'],
                ['temp_id' => 'photo_2.pdf', 'session_token' => $token, 'document_type_id' => $photoType->id, 'original_name' => 'bundle (Page 2).pdf'],
            ],
            'candidate_fields' => ['passport_number' => 'PA1234567', 'district' => 'Kathmandu'],
        ])->assertSessionHasNoErrors();

        $this->assertFalse($oldPhoto->fresh()->is_current);
        $this->assertSame(2, CandidateDocument::where('candidate_id', $candidate->id)->where('document_type_id', $photoType->id)->where('is_current', true)->count());
        $this->assertSame('Kathmandu', $candidate->fresh()->district);
    }

    public function test_batch_upload_rejects_details_from_a_different_passport(): void
    {
        $candidate = Candidate::factory()->create(['passport_number' => 'PA1234567']);
        $passportType = DocumentType::where('code', 'passport')->firstOrFail();
        $token = (string) Str::uuid();
        Storage::disk('local')->put("temp_dossiers/{$token}/passport.pdf", file_get_contents(base_path('tests/Fixtures/dossier_page_1.pdf')));

        $this->actingAs($this->user)->post(route('candidates.documents.batch-store', $candidate), [
            'dossier_documents' => [[
                'temp_id' => 'passport.pdf',
                'session_token' => $token,
                'document_type_id' => $passportType->id,
                'original_name' => 'passport.pdf',
            ]],
            'candidate_fields' => ['passport_number' => 'DIFFERENT123'],
        ])->assertSessionHasErrors('candidate_fields.passport_number');

        $this->assertSame(0, $candidate->documents()->count());
        $this->assertSame('PA1234567', $candidate->fresh()->passport_number);
    }

    public function test_scan_dossier_preserves_every_page_for_review_when_ai_is_rate_limited(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['code' => 429]], 429),
        ]);

        $fixtureDir = base_path('tests/Fixtures');
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'dossier (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'dossier (Page 2).pdf', 'application/pdf', null, true),
            ],
            'master_files' => [
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'dossier.pdf', 'application/pdf', null, true),
            ],
        ]);

        $response->assertOk();
        $this->assertSame(['other', 'other', 'complete_dossier'], array_column($response->json('documents'), 'document_type_code'));
        $this->assertTrue($response->json('documents.0.needs_review'));
        $this->assertTrue($response->json('documents.1.needs_review'));
        $this->assertStringContainsString('request limit', $response->json('analysis_warning'));
        Http::assertSentCount(2);
    }

    public function test_scan_dossier_uses_flash_lite_when_primary_model_is_rate_limited(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['error' => ['code' => 429]], 429)
                ->push($this->geminiResponse([
                    'document_type' => 'dossier_bundle',
                    'candidate_details' => ['phone' => 'police-office-number', 'email' => 'medical-center@example.com'],
                    'pages' => [
                        ['page_number' => 1, 'document_type' => 'passport', 'extracted_data' => [
                            'first_name' => 'Test',
                            'passport_number' => 'PA1234567',
                            'date_of_birth' => '2000-01-02',
                        ]],
                        ['page_number' => 2, 'document_type' => 'medical_report', 'status' => 'FIT', 'extracted_data' => [
                            'email' => 'medical-center@example.com',
                        ]],
                    ],
                ])),
        ]);

        $fixtureDir = base_path('tests/Fixtures');
        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [
                new UploadedFile("{$fixtureDir}/dossier_page_1.pdf", 'dossier (Page 1).pdf', 'application/pdf', null, true),
                new UploadedFile("{$fixtureDir}/dossier_page_2.pdf", 'dossier (Page 2).pdf', 'application/pdf', null, true),
            ],
            'master_files' => [
                new UploadedFile("{$fixtureDir}/two_page_dossier.pdf", 'dossier.pdf', 'application/pdf', null, true),
            ],
        ]);

        $response->assertOk();
        $this->assertSame(['passport', 'medical_report', 'complete_dossier'], array_column($response->json('documents'), 'document_type_code'));
        $this->assertSame('PA1234567', $response->json('candidate_fields.passport_number'));
        $this->assertSame('2000-01-02', $response->json('candidate_fields.date_of_birth'));
        $this->assertNull($response->json('candidate_fields.phone'));
        $this->assertNull($response->json('candidate_fields.email'));
        $this->assertNull($response->json('analysis_warning'));
        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'gemini-3.1-flash-lite:generateContent'));
    }

    public function test_scan_dossier_keeps_personal_contact_details_from_a_cv(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiResponse([
                'document_type' => 'other',
                'summary' => 'Candidate CV',
                'candidate_details' => [
                    'phone' => '+977-9800000000',
                    'email' => 'candidate@example.com',
                ],
            ])),
        ]);

        $response = $this->actingAs($this->user)->postJson(route('candidates.smart-dossier-scan'), [
            'files' => [UploadedFile::fake()->image('candidate_cv.jpg', 800, 600)],
        ]);

        $response->assertOk();
        $this->assertSame('+977-9800000000', $response->json('candidate_fields.phone'));
        $this->assertSame('candidate@example.com', $response->json('candidate_fields.email'));
    }

    public function test_document_vault_lists_every_saved_page_even_when_they_share_a_type(): void
    {
        $candidate = Candidate::factory()->create();
        $otherType = DocumentType::where('code', 'other')->firstOrFail();

        foreach (['bundle (Page 1).pdf', 'bundle (Page 2).pdf'] as $fileName) {
            CandidateDocument::factory()->create([
                'candidate_id' => $candidate->id,
                'document_type_id' => $otherType->id,
                'original_name' => $fileName,
                'uploaded_by' => $this->user->id,
            ]);
        }

        $this->actingAs($this->user)
            ->get(route('candidates.documents.index', $candidate))
            ->assertOk()
            ->assertSee('Scan Mixed PDF')
            ->assertSee('js/smart-dossier-upload.js')
            ->assertSee('All Saved Document Pages (2)')
            ->assertSee('bundle (Page 1).pdf')
            ->assertSee('bundle (Page 2).pdf');
    }

    public function test_photo_slot_accepts_a_photo_page_saved_as_pdf(): void
    {
        $candidate = Candidate::factory()->create();
        $photoType = DocumentType::where('code', 'photo')->firstOrFail();
        $fixture = base_path('tests/Fixtures/dossier_page_1.pdf');

        $this->actingAs($this->user)
            ->post(route('candidates.documents.store', $candidate), [
                'document_type_id' => $photoType->id,
                'document_file' => new UploadedFile($fixture, 'portrait.pdf', 'application/pdf', null, true),
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $photoType->id,
            'original_name' => 'portrait.pdf',
        ]);
    }

    public function test_candidate_registration_preserves_page_pdfs_and_complete_bundle(): void
    {
        $sessionToken = 'test-session-multipage-bundle-456';
        $tempDir = "temp_dossiers/{$sessionToken}";
        Storage::disk('local')->makeDirectory($tempDir);

        $tempFiles = [
            'tmp_page_1.pdf' => 'dossier_page_1.pdf',
            'tmp_page_2.pdf' => 'dossier_page_2.pdf',
            'master_bundle.pdf' => 'two_page_dossier.pdf',
        ];
        foreach ($tempFiles as $tempName => $fixtureName) {
            Storage::disk('local')->put("{$tempDir}/{$tempName}", file_get_contents(base_path("tests/Fixtures/{$fixtureName}")));
        }

        $passportType = DocumentType::where('code', 'passport')->first();
        $medicalType = DocumentType::where('code', 'medical_report')->first();
        $masterType = DocumentType::where('code', 'complete_dossier')->first();

        $payload = [
            'first_name' => 'Bikash',
            'last_name' => 'Thapa',
            'gender' => 'male',
            'date_of_birth' => '1998-05-12',
            'passport_number' => '10998877',
            'passport_issue_date' => '2019-01-10',
            'passport_expiry_date' => '2029-01-09',
            'district' => 'Kavrepalanchok',
            'province' => 'Bagmati',
            'address' => 'Banepa-04',
            'experience_type' => 'fresher',
            'medical_status' => 'fit',
            'status' => 'registered',
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'dossier_documents' => [
                ['temp_id' => 'tmp_page_1.pdf', 'session_token' => $sessionToken, 'document_type_id' => $passportType->id, 'original_name' => 'dossier (Page 1).pdf'],
                ['temp_id' => 'tmp_page_2.pdf', 'session_token' => $sessionToken, 'document_type_id' => $medicalType->id, 'original_name' => 'dossier (Page 2).pdf'],
                ['temp_id' => 'master_bundle.pdf', 'session_token' => $sessionToken, 'document_type_id' => $masterType->id, 'original_name' => 'dossier (Complete Master Bundle).pdf'],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('candidates.store'), $payload);
        $response->assertSessionHasNoErrors();
        $candidate = Candidate::where('passport_number', '10998877')->first();
        $this->assertNotNull($candidate);
        $this->assertSame(3, $candidate->documents()->count());

        foreach ([$passportType->id => 'dossier_page_1.pdf', $medicalType->id => 'dossier_page_2.pdf', $masterType->id => 'two_page_dossier.pdf'] as $typeId => $fixtureName) {
            $document = $candidate->documents()->where('document_type_id', $typeId)->first();
            $this->assertSame(
                file_get_contents(base_path("tests/Fixtures/{$fixtureName}")),
                Storage::disk('local')->get($document->file_path)
            );
        }

        $this->assertFalse(Storage::disk('local')->exists($tempDir));
    }

    public function test_candidate_store_with_dossier_documents_json_payload(): void
    {
        Storage::fake('local');

        $sessionToken = (string) Str::uuid();
        $tempDir = "temp_dossiers/{$sessionToken}";
        $firstPage = "tmp_{$sessionToken}_0_page_1.pdf";
        $secondPage = "tmp_{$sessionToken}_0_page_2.pdf";
        Storage::disk('local')->put("{$tempDir}/{$firstPage}", file_get_contents(base_path('tests/Fixtures/dossier_page_1.pdf')));
        Storage::disk('local')->put("{$tempDir}/{$secondPage}", file_get_contents(base_path('tests/Fixtures/dossier_page_2.pdf')));

        $passportType = DocumentType::where('code', 'passport')->first();
        $medicalType = DocumentType::where('code', 'medical_report')->first();

        $dossierJson = json_encode([
            [
                'temp_id' => $firstPage,
                'session_token' => $sessionToken,
                'document_type_id' => $passportType->id,
                'original_name' => 'scan (Page 1 — Original Passport).pdf',
                'expiry_date' => '2030-01-01',
            ],
            [
                'temp_id' => $secondPage,
                'session_token' => $sessionToken,
                'document_type_id' => $medicalType->id,
                'original_name' => 'scan (Page 2 — Medical Fitness Report).pdf',
                'expiry_date' => '2027-01-01',
            ],
        ]);

        $payload = [
            'first_name' => 'JSON',
            'last_name' => 'DossierUser',
            'passport_number' => '12349988',
            'date_of_birth' => '1995-05-15',
            'gender' => 'male',
            'passport_issue_date' => '2020-01-01',
            'passport_expiry_date' => '2030-01-01',
            'passport_issue_place' => 'Kathmandu',
            'experience_type' => 'fresher',
            'medical_status' => 'fit',
            'status' => 'registered',
            'dossier_documents_json' => $dossierJson,
            'dossier_session_token' => $sessionToken,
        ];

        $response = $this->actingAs($this->user)->post(route('candidates.store'), $payload);

        $response->assertSessionHasNoErrors();
        $candidate = Candidate::where('passport_number', '12349988')->first();
        $this->assertNotNull($candidate);

        $this->assertEquals(2, $candidate->documents()->count());
        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $passportType->id,
            'original_name' => 'scan (Page 1 — Original Passport).pdf',
        ]);
        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $medicalType->id,
            'original_name' => 'scan (Page 2 — Medical Fitness Report).pdf',
        ]);

        $this->assertFalse(Storage::disk('local')->exists($tempDir));
    }
}
