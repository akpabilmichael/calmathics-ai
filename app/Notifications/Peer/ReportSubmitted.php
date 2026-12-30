<?php

namespace App\Notifications\Peer;

use App\Models\Peer\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportSubmitted extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'peer_report_submitted',
            'title' => 'New Peer Learning report',
            'message' => 'A '.$this->report->category->label().' report was submitted and needs review.',
            'url' => route('admin.peer.reports.index'),
        ];
    }
}
