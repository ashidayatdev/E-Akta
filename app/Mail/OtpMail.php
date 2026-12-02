<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $expiresAt;

    public function __construct($code, $expiresAt = null)
    {
        $this->code = $code;
        $this->expiresAt = $expiresAt;
    }

    public function build()
    {
        return $this->subject('Kode OTP E-Akta')
                    ->view('emails.otp')
                    ->with([
                        'code' => $this->code,
                        'expiresAt' => $this->expiresAt,
                    ]);
    }
}
