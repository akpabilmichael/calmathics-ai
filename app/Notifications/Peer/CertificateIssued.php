<?php

namespace App\Notifications\Peer;

use App\Models\Peer\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CertificateIssued extends Notification
{
    use Queueable;

    public function __construct(public Certificate $certificate)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_issued',
            'title' => 'Certificate issued',
            'message' => 'CalMathics issued your "'.$this->certificate->title.'" certificate.',
            'url' => route('peer.certificates.show', $this->certificate),
        ];
    }
}
