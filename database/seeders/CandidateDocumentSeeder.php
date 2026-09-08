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
                Storage::disk('local')->put($filePath, $this->getValidPdfContent('Original Passport Copy', $candidate->full_name, $candidate->passport_number));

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
                Storage::disk('local')->put($photoPath, $this->getValidJpegContent());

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
                Storage::disk('local')->put($medPath, $this->getValidPdfContent('GAMCA Medical Screening Clearance', $candidate->full_name, $candidate->passport_number));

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

    /**
     * Generate minimal valid PDF document bytes.
     */
    protected function getValidPdfContent(string $title, string $candidateName, string $passportNumber): string
    {
        $stream = "BT /F1 16 Tf 50 720 Td (INSPIRE RECRUITMENT ERP) Tj 0 -30 Td /F1 12 Tf (Document: {$title}) Tj 0 -20 Td (Candidate: {$candidateName}) Tj 0 -20 Td (Passport: {$passportNumber}) Tj 0 -20 Td (Status: Verified in Private Storage Vault) Tj ET";
        $length = strlen($stream);

        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]/Resources<</Font<</F1<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>>>>>/Contents 4 0 R>>endobj\n4 0 obj<</Length {$length}>>stream\n{$stream}\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000056 00000 n \n0000000111 00000 n \n0000000262 00000 n \ntrailer<</Size 5/Root 1 0 R>>\nstartxref\n".(330 + $length)."\n%%EOF";
    }

    /**
     * Generate minimal valid 1x1 JPEG image bytes.
     */
    protected function getValidJpegContent(): string
    {
        return base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
    }
}
