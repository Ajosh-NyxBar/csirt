<?php

namespace App\Mail;

use App\Models\DinasReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DinasReportNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $dinasReport;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(DinasReport $dinasReport)
    {
        $this->dinasReport = $dinasReport;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Laporan Dinas Baru - ' . $this->dinasReport->report_number)
                    ->view('emails.dinas-report-notification')
                    ->with([
                        'report' => $this->dinasReport,
                        'reportUrl' => route('dinas-reports.show', $this->dinasReport)
                    ]);
    }
}
