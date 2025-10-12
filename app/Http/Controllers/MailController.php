<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Strand;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Room;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Log;

class MailController extends Controller
{
    // Para sa email nga ma-send sa student after ma-approve ang registration
    public function sendApprovalEmail($id)
    {
        try {
            $registration = Registration::findOrFail($id);

            if ($registration->current_status !== 'Approved') {
                throw new \Exception('Registration is not approved.');
            }

            // Get strand and section
            $strand = Strand::where('Strand_Name', $registration->Strand)->firstOrFail();
            $section = Section::where('StrandID', $strand->StrandID)
                ->where('Grade_Level', $registration->GradeLevel)
                ->firstOrFail();

            // Get room
            $room = Room::where('StrandID', $strand->StrandID)
                ->where('Grade_Level', $registration->GradeLevel)
                ->where('is_available', true)
                ->inRandomOrder()
                ->firstOrFail();

            // Get subjects
            $subjects = Subject::where('StrandID', $strand->StrandID)
                ->where('Grade_Level', $registration->GradeLevel)
                ->get();

            // Send email with all required parameters
            Mail::to($registration->Email)
                ->send(new TestMail(
                    $registration,
                    $section,
                    $strand,
                    $room,
                    $subjects
                ));

            Log::info('Registration approval email sent', [
                'registration_id' => $registration->RegistrationID,
                'email' => $registration->Email,
                'strand' => $strand->Strand_Name,
                'section' => $section->Section_Name,
                'room' => $room->Room_Number,
                'subjects_count' => $subjects->count()
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send registration approval email', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}
