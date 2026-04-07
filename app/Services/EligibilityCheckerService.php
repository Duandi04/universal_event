<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use App\Models\MahasiswaProfile;

class EligibilityCheckerService
{
    /**
     * Check if a user is eligible to register for an event based on EventTargets.
     */
    public function check(User $user, Event $event): array
    {
        // Require student profile to check eligibility if there are targeting rules
        $profile = MahasiswaProfile::where('user_id', $user->id)->first();
        
        $targets = $event->targets;

        // If no specific targets exist, the event is open for all
        if ($targets->isEmpty()) {
            return ['eligible' => true, 'message' => ''];
        }

        if (!$profile) {
            return ['eligible' => false, 'message' => 'Hanya mahasiswa dengan profil lengkap yang dapat mendaftar.'];
        }

        foreach ($targets as $target) {
            // Target by Fakultas
            if ($target->targetable_type === \App\Models\Fakultas::class && $target->targetable_id) {
                if ($profile->programStudi && $profile->programStudi->fakultas_id === $target->targetable_id) {
                    return ['eligible' => true, 'message' => ''];
                }
            }

            // Target by Prodi
            if ($target->targetable_type === \App\Models\ProgramStudi::class && $target->targetable_id) {
                if ($profile->program_studi_id === $target->targetable_id) {
                    // Check extra constraints (Angkatan & Semester)
                    $extra = $target->extra;
                    $angkatanValid = true;
                    $semesterValid = true;

                    if (isset($extra['angkatan']) && is_array($extra['angkatan']) && !empty($extra['angkatan'])) {
                        if (!in_array($profile->angkatan, $extra['angkatan'])) {
                            $angkatanValid = false;
                        }
                    }

                    if (isset($extra['semester']) && is_array($extra['semester']) && !empty($extra['semester'])) {
                        if (!in_array($profile->semester, $extra['semester'])) {
                            $semesterValid = false;
                        }
                    }

                    if ($angkatanValid && $semesterValid) {
                        return ['eligible' => true, 'message' => ''];
                    }
                }
            }
        }

        return ['eligible' => false, 'message' => 'Anda tidak memenuhi kriteria target peserta untuk event ini.'];
    }
}
