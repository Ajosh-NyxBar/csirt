<?php

namespace App\Mail;

use App\Models\IncidentReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class IncidentReportNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $incidentReport;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(IncidentReport $incidentReport)
    {
        $this->incidentReport = $incidentReport;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $reportUrl = route('incident-reports.show', $this->incidentReport);
        
        return $this->view('emails.incident-report-notification')
                    ->subject('🚨 LAPORAN INSIDEN BARU - ' . $this->incidentReport->incident_title)
                    ->with([
                        'report' => $this->incidentReport,
                        'reportUrl' => $reportUrl
                    ]);
    }
}
