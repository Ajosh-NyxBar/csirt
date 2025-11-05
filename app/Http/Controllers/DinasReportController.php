<?php

namespace App\Http\Controllers;

use App\Models\DinasReport;
use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DinasReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->is_superadmin) {
            // Super admin bisa lihat semua laporan
            $reports = DinasReport::with(['user', 'assignedAdmin'])->latest()->paginate(10);
        } elseif ($user->is_admin && $user->admin_role_id) {
            // Admin sesuai bidang hanya bisa lihat laporan bidangnya
            $adminRole = AdminRole::find($user->admin_role_id);
            $reports = DinasReport::where('field_type', $adminRole->name)
                                 ->with(['user', 'assignedAdmin'])
                                 ->latest()
                                 ->paginate(10);
        } else {
            // User biasa hanya bisa lihat laporannya sendiri
            $reports = DinasReport::where('user_id', $user->id)
                                 ->with(['assignedAdmin'])
                                 ->latest()
                                 ->paginate(10);
        }

        $adminRoles = AdminRole::all();
        
        return view('dashboard.dinas-reports.index', compact('reports', 'adminRoles'));
    }

    public function create()
    {
        $adminRoles = AdminRole::all();
        return view('dashboard.dinas-reports.create', compact('adminRoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'field_type' => 'required|in:jaringan,cyber,aplikasi',
            'priority' => 'required|in:low,medium,high,critical',
            'dinas_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'required|email|max:255',
            'attachments.*' => 'nullable|file|max:10240' // 10MB max per file
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('dinas-reports', $filename, 'public');
                $attachments[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'stored_name' => $filename,
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ];
            }
        }

        $report = DinasReport::create([
            'title' => $request->title,
            'description' => $request->description,
            'field_type' => $request->field_type,
            'priority' => $request->priority,
            'user_id' => Auth::id(),
            'dinas_name' => $request->dinas_name,
            'contact_person' => $request->contact_person,
            'contact_phone' => $request->contact_phone,
            'contact_email' => $request->contact_email,
            'attachments' => $attachments
        ]);

        // Auto-assign ke admin sesuai bidang
        $this->autoAssignReport($report);

        // Kirim notifikasi email ke admin terkait
        $this->sendNotificationToAdmin($report);

        return redirect()->route('dinas-reports.index')
                        ->with('success', 'Laporan berhasil dibuat dengan nomor: ' . $report->report_number);
    }

    public function show(DinasReport $dinasReport)
    {
        $this->authorize('view', $dinasReport);
        
        return view('dashboard.dinas-reports.show', compact('dinasReport'));
    }

    public function edit(DinasReport $dinasReport)
    {
        $this->authorize('update', $dinasReport);
        
        $adminRoles = AdminRole::all();
        return view('dashboard.dinas-reports.edit', compact('dinasReport', 'adminRoles'));
    }

    public function update(Request $request, DinasReport $dinasReport)
    {
        $this->authorize('update', $dinasReport);
        
        $request->validate([
            'status' => 'required|in:open,in_progress,investigating,coordinating,implementing,testing,resolved,closed',
            'admin_notes' => 'nullable|string',
            // Identification fields
            'incident_date' => 'nullable|date',
            'receiver_name' => 'nullable|string|max:255',
            // Containment fields
            'cause_analysis' => 'nullable|string',
            'impact_analysis' => 'nullable|string',
            // Eradication fields
            'incident_category' => 'nullable|string|max:255',
            'corrective_action' => 'nullable|string',
            'control_date' => 'nullable|date',
            // Recovery fields
            'root_cause' => 'nullable|string',
            'corrective_measures' => 'nullable|string',
            'corrective_completion_date' => 'nullable|date',
            'pic_name' => 'nullable|string|max:255',
            'lesson_learned' => 'nullable|string'
        ]);

        // Track status change timestamps
        $statusTimestamps = [];
        if ($dinasReport->status !== $request->status) {
            switch ($request->status) {
                case 'open':
                    $statusTimestamps['opened_at'] = now();
                    break;
                case 'in_progress':
                    $statusTimestamps['in_progress_at'] = now();
                    break;
                case 'investigating':
                    $statusTimestamps['investigating_at'] = now();
                    break;
                case 'coordinating':
                    $statusTimestamps['coordinating_at'] = now();
                    break;
                case 'implementing':
                    $statusTimestamps['implementing_at'] = now();
                    break;
                case 'testing':
                    $statusTimestamps['testing_at'] = now();
                    break;
                case 'resolved':
                    $statusTimestamps['resolved_at'] = now();
                    break;
                case 'closed':
                    $statusTimestamps['closed_at'] = now();
                    break;
            }
        }

        $updateData = array_merge([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            // Identification fields
            'incident_date' => $request->incident_date,
            'receiver_name' => $request->receiver_name,
            // Containment fields
            'cause_analysis' => $request->cause_analysis,
            'impact_analysis' => $request->impact_analysis,
            // Eradication fields
            'incident_category' => $request->incident_category,
            'corrective_action' => $request->corrective_action,
            'control_date' => $request->control_date,
            // Recovery fields
            'root_cause' => $request->root_cause,
            'corrective_measures' => $request->corrective_measures,
            'corrective_completion_date' => $request->corrective_completion_date,
            'pic_name' => $request->pic_name,
            'lesson_learned' => $request->lesson_learned
        ], $statusTimestamps);

        $dinasReport->update($updateData);

        return redirect()->route('dinas-reports.show', $dinasReport)
                        ->with('success', 'Laporan dinas berhasil diperbarui dengan data incident response');
    }

    private function autoAssignReport(DinasReport $report)
    {
        $adminRole = AdminRole::where('name', $report->field_type)->first();
        
        if ($adminRole) {
            $admin = User::where('admin_role_id', $adminRole->id)
                        ->where('is_admin', true)
                        ->inRandomOrder()
                        ->first();
            
            if ($admin) {
                $report->update(['assigned_admin_id' => $admin->id]);
            }
        }
    }

    private function sendNotificationToAdmin(DinasReport $report)
    {
        // Kirim email ke admin yang di-assign
        if ($report->assignedAdmin) {
            Mail::to($report->assignedAdmin->email)->send(
                new \App\Mail\DinasReportNotification($report)
            );
        }
        
        // Kirim email ke semua superadmin
        $superAdmins = User::where('is_superadmin', 1)->get();
        foreach ($superAdmins as $superAdmin) {
            Mail::to($superAdmin->email)->send(
                new \App\Mail\DinasReportNotification($report)
            );
        }
        
        // Kirim email ke admin yang sesuai bidang (jika berbeda dengan assigned admin)
        if ($report->field_type) {
            $adminRole = AdminRole::where('name', $report->field_type)->first();
            
            if ($adminRole) {
                $admins = User::where('admin_role_id', $adminRole->id)
                             ->where('is_admin', true)
                             ->where('id', '!=', $report->assigned_admin_id ?? 0) // Hindari duplikasi
                             ->get();
                
                foreach ($admins as $admin) {
                    Mail::to($admin->email)->send(
                        new \App\Mail\DinasReportNotification($report)
                    );
                }
            }
        }
    }

    /**
     * Export dinas reports recap to PDF
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        
        // Get filters from request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $fieldType = $request->input('field_type');
        $priority = $request->input('priority');
        $status = $request->input('status');

        // Build query with filters and user permissions
        $query = DinasReport::with(['user', 'assignedAdmin']);

        // Apply user-based filtering
        if ($user->is_superadmin) {
            // Super admin bisa lihat semua laporan
        } elseif ($user->is_admin && $user->admin_role_id) {
            // Admin sesuai bidang hanya bisa lihat laporan bidangnya
            $adminRole = AdminRole::find($user->admin_role_id);
            $query->where('field_type', $adminRole->name);
        } else {
            // User biasa hanya bisa lihat laporannya sendiri
            $query->where('user_id', $user->id);
        }

        // Apply date filters
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Apply other filters
        if ($fieldType) {
            $query->where('field_type', $fieldType);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        // Generate summary statistics
        $summary = [
            'total_reports' => $reports->count(),
            'by_field_type' => $reports->groupBy('field_type')->map->count(),
            'by_priority' => $reports->groupBy('priority')->map->count(),
            'by_status' => $reports->groupBy('status')->map->count(),
            'period' => [
                'start' => $startDate ?: ($reports->count() > 0 ? $reports->min('created_at')?->format('Y-m-d') : null),
                'end' => $endDate ?: ($reports->count() > 0 ? $reports->max('created_at')?->format('Y-m-d') : null)
            ]
        ];

        $pdf = Pdf::loadView('dashboard.dinas-reports.pdf-recap', compact('reports', 'summary'))
                  ->setPaper('a4', 'landscape')
                  ->setOptions([
                      'defaultFont' => 'sans-serif',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => true
                  ]);

        $filename = 'Rekap_Laporan_Dinas_' . now()->format('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Http\Response
     */
    public function destroy(DinasReport $dinasReport)
    {
        // Only superadmin can delete reports
        if (!Auth::user()->is_superadmin) {
            return back()->with('error', 'Anda tidak memiliki izin untuk menghapus laporan!');
        }

        // Delete attachments from storage
        if ($dinasReport->attachments && is_array($dinasReport->attachments)) {
            foreach ($dinasReport->attachments as $attachment) {
                if (isset($attachment['path'])) {
                    Storage::disk('public')->delete($attachment['path']);
                }
            }
        }

        $reportNumber = $dinasReport->report_number;
        $dinasReport->delete();

        return redirect()->route('dinas-reports.index')
                        ->with('success', "Laporan '$reportNumber' berhasil dihapus!");
    }
}