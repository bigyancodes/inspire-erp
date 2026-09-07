<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CandidateDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reception = User::where('role', User::ROLE_RECEPTION)->first() ?? User::first();
        $docOfficer = User::where('role', User::ROLE_DOCUMENTATION)->first() ?? User::first();

        $passportType = DocumentType::where('code', 'passport')->first();
        $photoType = DocumentType::where('code', 'photo')->first();
        $policeType = DocumentType::where('code', 'police_report')->first();
        $medicalType = DocumentType::where('code', 'medical_report')->first();
        $tradeType = DocumentType::where('code', 'trade_certificate')->first();

        $candidates = Candidate::take(5)->get();

        foreach ($candidates as $candidate) {
            $dir = 'candidate_documents/'.$candidate->id;
            Storage::disk('local')->makeDirectory($dir);

            // 1. Passport Document (Verified for Selected/In-Process candidates)
            if ($passportType) {
                $fileName = 'passport_scan_'.$candidate->candidate_code.'.pdf';
                $filePath = $dir.'/'.$fileName;
                if (! Storage::disk('local')->exists($filePath)) {
                    Storage::disk('local')->put($filePath, '%PDF-1.4 Mock Passport Document for '.$candidate->full_name);
                }

                $isVerified = in_array($candidate->status, [
                    Candidate::STATUS_SELECTED,
                    Candidate::STATUS_VISA_APPLIED,
                    Candidate::STATUS_VISA_RECEIVED,
                    Candidate::STATUS_DEPLOYED,
                ]);

                CandidateDocument::updateOrCreate(
                    [
                        'candidate_id' => $candidate->id,
                        'document_type_id' => $passportType->id,
                        'version' => 1,
                    ],
                    [
                        'file_name' => $fileName,
                        'original_name' => 'Passport_'.$candidate->passport_number.'.pdf',
                        'file_path' => $filePath,
                        'file_size' => 1024 * 350,
                        'mime_type' => 'application/pdf',
                        'is_current' => true,
                        'expiry_date' => $candidate->passport_expiry_date,
                        'verification_status' => $isVerified ? CandidateDocument::STATUS_VERIFIED : CandidateDocument::STATUS_PENDING,
                        'verified_by' => $isVerified ? $docOfficer?->id : null,
                        'verified_at' => $isVerified ? now()->subDays(3) : null,
                        'uploaded_by' => $reception?->id,
                    ]
                );
            }

            // 2. Photo (Verified)
            if ($photoType) {
                $photoName = 'photo_'.$candidate->candidate_code.'.jpg';
                $photoPath = $dir.'/'.$photoName;
                if (! Storage::disk('local')->exists($photoPath)) {
                    Storage::disk('local')->put($photoPath, 'Mock JPEG Photo data');
                }

                CandidateDocument::updateOrCreate(
                    [
                        'candidate_id' => $candidate->id,
                        'document_type_id' => $photoType->id,
                        'version' => 1,
                    ],
                    [
                        'file_name' => $photoName,
                        'original_name' => 'PP_Size_Photo.jpg',
                        'file_path' => $photoPath,
                        'file_size' => 1024 * 180,
                        'mime_type' => 'image/jpeg',
                        'is_current' => true,
                        'verification_status' => CandidateDocument::STATUS_VERIFIED,
                        'verified_by' => $docOfficer?->id,
                        'verified_at' => now()->subDays(2),
                        'uploaded_by' => $reception?->id,
                    ]
                );
            }

            // 3. Medical Report for fit candidates
            if ($medicalType && $candidate->medical_status === Candidate::MEDICAL_FIT) {
                $medName = 'medical_report_'.$candidate->candidate_code.'.pdf';
                $medPath = $dir.'/'.$medName;
                if (! Storage::disk('local')->exists($medPath)) {
                    Storage::disk('local')->put($medPath, '%PDF-1.4 Mock GAMCA Medical Clearance Report');
                }

                CandidateDocument::updateOrCreate(
                    [
                        'candidate_id' => $candidate->id,
                        'document_type_id' => $medicalType->id,
                        'version' => 1,
                    ],
                    [
                        'file_name' => $medName,
                        'original_name' => 'GAMCA_Fitness_Certificate.pdf',
                        'file_path' => $medPath,
                        'file_size' => 1024 * 512,
                        'mime_type' => 'application/pdf',
                        'is_current' => true,
                        'expiry_date' => now()->addMonths(6),
                        'verification_status' => CandidateDocument::STATUS_VERIFIED,
                        'verified_by' => $docOfficer?->id,
                        'verified_at' => now()->subDay(),
                        'uploaded_by' => $docOfficer?->id,
                    ]
                );
            }
        }
    }
}
