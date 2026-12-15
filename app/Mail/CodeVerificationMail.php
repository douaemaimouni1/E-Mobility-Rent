<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class CodeVerificationMail extends Mailable
{
    public function __construct(public string $code, public string $prenom = '') {}

    public function build()
    {
        $html = "
        <div style='font-family:Segoe UI,Arial,sans-serif;max-width:480px;margin:auto;border:1px solid #E4E0D8;border-radius:10px;overflow:hidden'>
            <div style='background:#222;color:#fff;padding:16px 20px'>
                <strong style='font-size:16px'>E-Mobility</strong>
                <span style='color:#FFB92A;font-size:12px;margin-left:6px'>Rent Maroc</span>
            </div>
            <div style='padding:24px 20px;color:#222'>
                <p>Bonjour {$this->prenom},</p>
                <p>Voici votre code de vérification :</p>
                <p style='font-size:32px;font-weight:700;letter-spacing:8px;background:#FFF0CC;
                          text-align:center;padding:14px;border-radius:8px;margin:16px 0'>{$this->code}</p>
                <p style='font-size:13px;color:#555'>Ce code est valable <strong>60 secondes</strong>.
                Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.</p>
            </div>
        </div>";

        return $this->subject('Votre code de vérification E-Mobility Rent')->html($html);
    }
}