<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use App\Models\Certificate;
use App\Models\CertificateTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CertificateService
{
    /**
     * Generate a certificate for a user in an event.
     */
    public function generate(Event $event, User $user)
    {
        $template = CertificateTemplate::where('event_id', $event->id)
            ->where('is_active', true)
            ->first();

        if (!$template) {
            return null;
        }

        $certificateNumber = $this->generateCertificateNumber($event, $user);
        $qrContent = route('certificates.verify', ['uuid' => Str::uuid()]); // Placeholder for actual UUID logic

        $certificate = Certificate::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'certificate_number' => $certificateNumber,
            'qr_code' => $qrContent,
            'issued_at' => now(),
        ]);

        // Actual QR generation for the PDF
        $qrImage = base64_encode(QrCode::format('png')->size(100)->generate($qrContent));

        $data = [
            'template' => $template,
            'user' => $user,
            'event' => $event,
            'certificate' => $certificate,
            'qrImage' => $qrImage,
            'layout' => $template->layout_config
        ];

        $pdf = Pdf::loadView('certificates.pdf', $data)
            ->setPaper('a4', 'landscape');

        $fileName = 'certificates/' . $certificate->certificate_number . '.pdf';
        Storage::disk('public')->put($fileName, $pdf->output());

        $certificate->update(['file_path' => $fileName]);

        return $certificate;
    }

    /**
     * Internal helper to generate unique certificate numbers.
     */
    private function generateCertificateNumber(Event $event, User $user)
    {
        $year = date('Y');
        $random = strtoupper(Str::random(4));
        return "CERT/{$year}/" . Str::slug($event->category) . "/{$user->id}/{$random}";
    }
}
