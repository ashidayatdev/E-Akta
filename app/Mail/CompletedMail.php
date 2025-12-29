<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\BirthCertificate;

class CompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function build()
    {
        $babyFirstName = BirthCertificate::findOrFail($this->id)->baby->first_name;
        $babyLastName = BirthCertificate::findOrFail($this->id)->baby->last_name;
        $certificateNumber = BirthCertificate::findOrFail($this->id)->certificate_number;

        return $this->subject('Akta Selesai Dibuat')
                    ->view('emails.completed')
                    ->with([
                        'babyFirstName' => $babyFirstName,
                        'babyLastName' => $babyLastName, 
                        'certificateNumber' => $certificateNumber,
                    ]);
    }
}
