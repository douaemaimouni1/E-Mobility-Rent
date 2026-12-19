<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ResetPasswordMail extends Mailable
{
    public function __construct(public string $lien, public string $prenom = '') {}

    public function build()
    {
        $html = "
        <div style='font-family:Segoe UI,Arial,sans-serif;max-width:480px;margin:auto;border:1px solid #E4E0D8;border-radius:10px;overflow:hidden'>
            <div style='background:#222;color:#fff;padding:16px 20px'>
                <strong>E-Mobility</strong> <span style='color:#FFB92A;font-size:12px'>Rent Maroc</span>
            </div>
            <div style='padding:24px 20px;color:#222'>
                <p>Bonjour {$this->prenom},</p>
                <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
                <p style='text-align:center;margin:24px 0'>
                    <a href='{$this->lien}' style='background:#FFB92A;color:#222;padding:12px 22px;border-radius:6px;text-decoration:none;font-weight:700'>Choisir un nouveau mot de passe</a>
                </p>
                <p style='font-size:13px;color:#555'>Ce lien est valable <strong>30 minutes</strong>. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message : votre mot de passe ne sera pas modifié.</p>
            </div>
        </div>";

        return $this->subject('Réinitialisation de votre mot de passe E-Mobility Rent')->html($html);
    }
}