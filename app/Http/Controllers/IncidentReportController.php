<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\IncidentReportNotification;
use Barryvdh\DomPDF\Facade\Pdf;

class IncidentReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reports = IncidentReport::latest()->paginate(10);
        return view('dashboard.incident-reports.index', compact('reports'));
    }   

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.incident-reports.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => 'required|string|max:255',
            'reporter_position' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'incident_date' => 'required|date',
            'discovery_date' => 'required|date',
            'incident_title' => 'required|string|max:255',
            'incident_type' => 'required|string',
            'severity_level' => 'required|string',
            'affected_system' => 'required|string|max:255',
            'system_owner' => 'nullable|string|max:255',
            'ip_address' => 'nullable|string|max:255',
            'operating_system' => 'nullable|string|max:255',
            'incident_description' => 'required|string',
            'initial_actions' => 'nullable|string',
            'impact_assessment' => 'required|string',
            'current_status' => 'required|string',
            'evidence_files' => 'nullable|array|max:5',
            'evidence_files.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,txt,log|max:10240',
            'evidence_description' => 'nullable|string',
            'assistance_needed' => 'required|array|min:1',
            'urgency_level' => 'required|string',
            'preferred_contact' => 'required|string',
            'additional_notes' => 'nullable|string',
            'agreement' => 'required|accepted'
        ]);

        // Handle file uploads
        $evidenceFiles = [];
        if ($request->hasFile('evidence_files')) {
            foreach ($request->file('evidence_files') as $file) {
                $path = $file->store('incident-evidence', 'public');
                $evidenceFiles[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ];
            }
        }

        $report = IncidentReport::create([
            ...$validated,
            'evidence_files' => $evidenceFiles,
            'status' => 'open'
        ]);

        // Send notification to admin
        $this->sendNotificationToAdmin($report);

        return redirect()->route('incident-reports.index')
                        ->with('success', 'Laporan insiden berhasil dibuat dengan nomor: ' . $report->report_number);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\IncidentReport  $incidentReport
     * @return \Illuminate\Http\Response
     */
    public function show(IncidentReport $incidentReport)
    {
        return view('dashboard.incident-reports.show', [
            'report' => $incidentReport
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\IncidentReport  $incidentReport
     * @return \Illuminate\Http\Response
     */
    public function edit(IncidentReport $incidentReport)
    {
        return view('dashboard.incident-reports.edit', [
            'report' => $incidentReport
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\IncidentReport  $incidentReport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, IncidentReport $incidentReport)
    {
        $validated = $request->validate([
            // Informasi Pelapor
            'reporter_name' => 'required|string|max:255',
            'reporter_position' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'preferred_contact' => 'required|in:email,phone,whatsapp',
            
            // Detail Insiden
            'incident_title' => 'required|string|max:255',
            'incident_type' => 'required|in:malware_infection,unauthorized_access,data_breach,ddos_attack,phishing,website_defacement,social_engineering,ransomware,system_compromise,insider_threat,other',
            'incident_date' => 'required|date',
            'discovery_date' => 'required|date',
            'severity_level' => 'required|in:low,medium,high,critical',
            'urgency_level' => 'required|in:low,normal,urgent,immediate',
            'incident_description' => 'required|string',
            'initial_actions' => 'nullable|string',
            
            // Sistem Terdampak
            'affected_system' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'operating_system' => 'nullable|string|max:255',
            'impact_assessment' => 'required|in:no_impact,minor_impact,moderate_impact,major_impact,severe_impact',
            'current_status' => 'required|in:operational,degraded,partial_outage,full_outage,unknown',
            
            // Bukti Pendukung
            'evidence_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt,zip|max:10240',
            'evidence_description' => 'nullable|string',
            
            // Bantuan yang Dibutuhkan
            'assistance_needed' => 'nullable|array',
            'assistance_needed.*' => 'string|in:technical_analysis,incident_response,forensic_investigation,malware_analysis,vulnerability_assessment,system_recovery,security_consultation,training_awareness,communication_coordination,documentation_reporting',
            
            // Catatan Tambahan
            'additional_notes' => 'nullable|string',
        ]);

        // Handle file uploads
        $existingFiles = $incidentReport->evidence_files ?? [];
        
        if ($request->hasFile('evidence_files')) {
            $newFiles = [];
            foreach ($request->file('evidence_files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('evidence', $filename, 'public');
                $newFiles[] = $path;
            }
            // Merge with existing files
            $validated['evidence_files'] = array_merge($existingFiles, $newFiles);
        } else {
            // Keep existing files if no new files uploaded
            $validated['evidence_files'] = $existingFiles;
        }

        // Update the incident report
        $incidentReport->update($validated);

        return redirect()
            ->route('incident-reports.show', $incidentReport)
            ->with('success', 'Laporan insiden berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\IncidentReport  $incidentReport
     * @return \Illuminate\Http\Response
     */
    public function destroy(IncidentReport $incidentReport)
    {
        // Delete evidence files
        if ($incidentReport->evidence_files) {
            foreach ($incidentReport->evidence_files as $file) {
                Storage::disk('public')->delete($file['path']);
            }
        }

        $incidentReport->delete();

        return redirect()->route('incident-reports.index')
                        ->with('success', 'Laporan insiden berhasil dihapus.');
    }

    private function sendNotificationToAdmin(IncidentReport $report)
    {
        try {
            // Kirim email ke semua superadmin
            $superAdmins = \App\Models\User::where('is_superadmin', 1)->get();
            foreach ($superAdmins as $superAdmin) {
                Mail::to($superAdmin->email)->send(new IncidentReportNotification($report));
            }
            
            // Kirim email ke semua admin
            $admins = \App\Models\User::where('is_admin', 1)->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new IncidentReportNotification($report));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send incident report notification: ' . $e->getMessage());
        }
    }

    /**
     * Export incident reports recap to PDF
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request)
    {
        // Get filters from request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $severity = $request->input('severity');
        $status = $request->input('status');
        $organization = $request->input('organization');

        // Build query with filters
        $query = IncidentReport::query();

        if ($startDate) {
            $query->whereDate('incident_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('incident_date', '<=', $endDate);
        }

        if ($severity) {
            $query->where('severity_level', $severity);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($organization) {
            $query->where('organization', $organization);
        }

        $reports = $query->orderBy('incident_date', 'desc')->get();

        // Generate summary statistics
        $summary = [
            'total_reports' => $reports->count(),
            'by_severity' => $reports->groupBy('severity_level')->map->count(),
            'by_status' => $reports->groupBy('status')->map->count(),
            'by_organization' => $reports->groupBy('organization')->map->count(),
            'period' => [
                'start' => $startDate ?: $reports->min('incident_date')?->format('Y-m-d'),
                'end' => $endDate ?: $reports->max('incident_date')?->format('Y-m-d')
            ]
        ];

        $pdf = Pdf::loadView('dashboard.incident-reports.pdf-recap', compact('reports', 'summary'))
                  ->setPaper('a4', 'landscape')
                  ->setOptions([
                      'defaultFont' => 'sans-serif',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => true
                  ]);

        $filename = 'Rekap_Insiden_' . now()->format('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}
