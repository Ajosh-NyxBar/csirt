<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketResponse;
use App\Models\User;
use App\Models\ImageProperty;
use App\Models\Profil;
use App\Mail\TicketResponseNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['category', 'assignedTo', 'responses']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('reporter_name', 'like', "%{$search}%")
                  ->orWhere('reporter_email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by assigned user
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter tickets needing response
        if ($request->filled('needs_response') && $request->needs_response == '1') {
            $query->whereDoesntHave('responses', function ($q) {
                $q->where('is_visible_to_reporter', true);
            })->where('status', '!=', 'closed');
        }

        // Sort tickets
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tickets = $query->paginate(15)->appends($request->query());

        // Statistics
        $stats = [
            'total' => Ticket::count(),
            'new' => Ticket::where('status', 'new')->count(),
            'in_progress' => Ticket::whereIn('status', ['assigned', 'in_progress'])->count(),
            'overdue' => Ticket::where('status', '!=', 'closed')
                ->where('created_at', '<', now()->subHours(24))
                ->count(),
        ];

        // Get filter data
        $categories = TicketCategory::where('is_active', true)->get();
        $users = User::all();

        return view('dashboard.tickets.index', compact('tickets', 'stats', 'categories', 'users'));
    }

    public function create()
    {
        $categories = TicketCategory::where('is_active', true)->get();
        $users = User::all();

        return view('dashboard.tickets.create', compact('categories', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_details' => 'nullable|string',
            'affected_systems' => 'nullable|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'nullable|in:new,assigned,in_progress,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'reporter_phone' => 'nullable|string|max:20',
            'reporter_organization' => 'nullable|string|max:255',
            'reporter_ip' => 'nullable|ip',
            'incident_date' => 'nullable|date',
            'attachments.*' => 'nullable|file|max:10240', // 10MB max per file
        ]);

        // Generate unique ticket number
        $validated['ticket_number'] = $this->generateTicketNumber();
        $validated['status'] = $validated['status'] ?? 'new';
        $validated['reporter_ip'] = $validated['reporter_ip'] ?? $request->ip();

        // Handle attachments
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validated['attachments'] = json_encode($attachments);
        }

        $ticket = Ticket::create($validated);

        // If it's a draft, return JSON response
        if ($request->is_draft) {
            return response()->json(['success' => true, 'ticket_id' => $ticket->id]);
        }

        return redirect()->route('dashboard.tickets.show', $ticket->ticket_number)
            ->with('success', 'Ticket created successfully!');
    }

    public function show($ticketNumber)
    {
        $ticket = Ticket::with(['category', 'assignedTo', 'responses.user'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        $users = User::all();
        $categories = TicketCategory::where('is_active', true)->get();

        return view('dashboard.tickets.show', compact('ticket', 'users', 'categories'));
    }

    public function edit($ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();
        $categories = TicketCategory::where('is_active', true)->get();
        $users = User::all();

        return view('dashboard.tickets.edit', compact('ticket', 'categories', 'users'));
    }

    public function update(Request $request, $ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_details' => 'nullable|string',
            'affected_systems' => 'nullable|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'nullable|in:new,assigned,in_progress,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'reporter_phone' => 'nullable|string|max:20',
            'reporter_organization' => 'nullable|string|max:255',
            'reporter_ip' => 'nullable|ip',
            'incident_date' => 'nullable|date',
            'attachments.*' => 'nullable|file|max:10240',
            'remove_attachments' => 'nullable|array',
        ]);

        // Handle attachment removal
        if ($request->filled('remove_attachments')) {
            $currentAttachments = json_decode($ticket->attachments, true) ?? [];
            foreach ($request->remove_attachments as $index => $remove) {
                if ($remove && isset($currentAttachments[$index])) {
                    Storage::disk('public')->delete($currentAttachments[$index]['path']);
                    unset($currentAttachments[$index]);
                }
            }
            $validated['attachments'] = json_encode(array_values($currentAttachments));
        }

        // Handle new attachments
        if ($request->hasFile('attachments')) {
            $currentAttachments = json_decode($ticket->attachments, true) ?? [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                $currentAttachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validated['attachments'] = json_encode($currentAttachments);
        }

        $ticket->update($validated);

        // If it's a draft save, return JSON response
        if ($request->is_draft) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('dashboard.tickets.show', $ticket->ticket_number)
            ->with('success', 'Ticket updated successfully!');
    }

    public function destroy($ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();

        // Delete attachments
        if ($ticket->attachments) {
            $attachments = json_decode($ticket->attachments, true);
            foreach ($attachments as $attachment) {
                Storage::disk('public')->delete($attachment['path']);
            }
        }

        $ticket->delete();

        return redirect()->route('dashboard.tickets.index')
            ->with('success', 'Ticket deleted successfully!');
    }

    public function dashboard()
    {
        $stats = [
            'total_tickets' => Ticket::count(),
            'new_tickets' => Ticket::where('status', 'new')->count(),
            'in_progress_tickets' => Ticket::whereIn('status', ['assigned', 'in_progress'])->count(),
            'resolved_tickets' => Ticket::where('status', 'resolved')->count(),
            'closed_tickets' => Ticket::where('status', 'closed')->count(),
            'overdue_tickets' => Ticket::where('status', '!=', 'closed')
                ->where('created_at', '<', now()->subHours(24))
                ->count(),
        ];

        $recent_tickets = Ticket::with(['category', 'assignedTo'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $priority_distribution = Ticket::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority');

        $category_distribution = Ticket::with('category')
            ->selectRaw('category_id, COUNT(*) as count')
            ->groupBy('category_id')
            ->get()
            ->pluck('count', 'category.name');

        return view('dashboard.tickets.dashboard', compact(
            'stats',
            'recent_tickets', 
            'priority_distribution',
            'category_distribution'
        ));
    }

    private function generateTicketNumber()
    {
        $prefix = 'TKT';
        $date = now()->format('Ymd');
        
        // Get the last ticket number for today
        $lastTicket = Ticket::where('ticket_number', 'like', $prefix . $date . '%')
            ->orderBy('ticket_number', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = intval(substr($lastTicket->ticket_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $date . $newNumber;
    }

    public function downloadAttachment($ticketNumber, $attachmentIndex)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();
        $attachments = json_decode($ticket->attachments, true);

        if (!isset($attachments[$attachmentIndex])) {
            abort(404, 'Attachment not found');
        }

        $attachment = $attachments[$attachmentIndex];
        $filePath = storage_path('app/public/' . $attachment['path']);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, $attachment['name']);
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'ticket_ids' => 'required|array',
            'ticket_ids.*' => 'exists:tickets,id',
            'action' => 'required|in:assign,change_status,change_priority,delete',
            'value' => 'nullable|string',
        ]);

        $tickets = Ticket::whereIn('id', $validated['ticket_ids']);

        switch ($validated['action']) {
            case 'assign':
                $tickets->update(['assigned_to' => $validated['value']]);
                break;
            case 'change_status':
                $tickets->update(['status' => $validated['value']]);
                break;
            case 'change_priority':
                $tickets->update(['priority' => $validated['value']]);
                break;
            case 'delete':
                $tickets->delete();
                break;
        }

        return redirect()->back()->with('success', 'Bulk action completed successfully!');
    }

    public function addResponse(Request $request, $ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();

        $validated = $request->validate([
            'message' => 'required|string',
            'type' => 'required|in:response,solution,clarification,update,internal_note',
            'is_visible_to_reporter' => 'boolean',
            'send_email' => 'boolean'
        ]);

        // Create the response
        $response = $ticket->responses()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'type' => $validated['type'],
            'sender_type' => 'staff',
            'is_visible_to_reporter' => $request->boolean('is_visible_to_reporter'),
        ]);

        // Update ticket status if needed
        if ($request->filled('update_status')) {
            $ticket->update(['status' => $request->update_status]);
        }

        // Update first response time if this is the first response
        if (!$ticket->first_response_at) {
            $ticket->update(['first_response_at' => now()]);
        }

        // Send email notification to reporter if requested and response is visible
        if ($request->boolean('send_email') && $request->boolean('is_visible_to_reporter')) {
            try {
                Mail::to($ticket->reporter_email)->send(new TicketResponseNotification($ticket, $response));
            } catch (\Exception $e) {
                \Log::error('Failed to send response email: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Response added successfully!');
    }
}
