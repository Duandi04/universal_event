<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Models\EventRegistration;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    protected $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Show the design interface for event certificates.
     */
    public function design(Event $event)
    {
        $this->authorize('update', $event);

        $template = CertificateTemplate::firstOrCreate(
            ['event_id' => $event->id],
            [
                'name' => 'Template ' . $event->title,
                'background_path' => '',
                'layout_config' => [
                    'name_x' => 148, 'name_y' => 100, 'name_size' => 36, 'name_color' => '#000000',
                    'number_x' => 20, 'number_y' => 20, 'number_size' => 12, 'number_color' => '#666666',
                    'date_text' => 'Batam, [DATE]', 'date_x' => 148, 'date_y' => 150, 'date_size' => 14, 'date_color' => '#000000',
                    'info_text' => 'Diberikan Atas Kehadirannya Sebagai Peserta', 'info_x' => 148, 'info_y' => 135, 'info_size' => 16, 'info_color' => '#333333',
                    'qr_x' => 20, 'qr_y' => 20
                ]
            ]
        );

        return view('certificates.design', compact('event', 'template'));
    }

    /**
     * Update certificate template design.
     */
    public function updateTemplate(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $template = CertificateTemplate::where('event_id', $event->id)->firstOrFail();

        $validated = $request->validate([
            'background' => 'nullable|image|max:5120',
            'layout_config' => 'required|array',
        ]);

        if ($request->hasFile('background')) {
            if ($template->background_path) {
                Storage::disk('public')->delete($template->background_path);
            }
            $template->background_path = $request->file('background')->store('certificates/templates', 'public');
        }

        $template->layout_config = $validated['layout_config'];
        $template->save();

        return back()->with('success', 'Desain sertifikat berhasil diperbarui.');
    }

    /**
     * Bulk generate certificates for all confirmed participants.
     */
    public function generate(Event $event)
    {
        $this->authorize('update', $event);

        $registrations = EventRegistration::where('event_id', $event->id)
            ->where('status', 'CONFIRMED')
            ->whereHas('attendance') // Only those who attended
            ->get();

        $count = 0;
        foreach ($registrations as $reg) {
            $this->certificateService->generate($event, $reg->user);
            $count++;
        }

        return back()->with('success', "Berhasil menerbitkan {$count} sertifikat.");
    }

    /**
     * Show the public verification search page.
     */
    public function publicVerify(Request $request)
    {
        $certificate = null;
        if ($request->filled('code')) {
            $certificate = Certificate::with(['event', 'user'])
                ->where('qr_code', 'LIKE', '%' . $request->code . '%')
                ->first();
                
            if (!$certificate && $request->has('code')) {
                return back()->with('error', 'Sertifikat tidak ditemukan. Pastikan kode yang Anda masukkan benar.');
            }
        }

        return view('certificates.verify-page', compact('certificate'));
    }

    /**
     * Verify a certificate via QR code direct link.
     */
    public function verify($qrCode)
    {
        $certificate = Certificate::with(['event', 'user'])
            ->where('qr_code', 'LIKE', '%' . $qrCode . '%')
            ->firstOrFail();

        return view('certificates.verify', compact('certificate'));
    }
}
