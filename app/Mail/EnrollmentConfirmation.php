<?php

namespace App\Mail;

use App\Models\StudentRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnrollmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $student;

    public $missing; // track missing items

    public $password; // add password property

    public function __construct(StudentRegistration $student, $missing = [], $password = null)
    {
        $this->student = $student;
        $this->missing = $missing;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Enrollment Submitted Successfully')
            ->view('emails.enrollment_confirmation');
    }
}
