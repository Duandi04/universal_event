<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateVerification;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show($qrCode)
    {
        $certificate = Certificate::where('qr_code', $qrCode)
            ->with(['user.mahasiswaProfile', 'event.organizer'])
            ->first();

        if ($certificate) {
            CertificateVerification::create([
                'certificate_id' => $certificate->id,
                'scanned_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return view('public.verification.show', compact('certificate'));
    }
}
