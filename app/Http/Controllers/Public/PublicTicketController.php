<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Mail\TicketCreatedNotification;
use App\Mail\TicketConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class PublicTicketController extends Controller
{
    public function create()
    {
        $categories = TicketCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.tickets.create', compact('categories'));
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
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'reporter_phone' => 'nullable|string|max:20',
            'reporter_organization' => 'nullable|string|max:255',
            'incident_date' => 'nullable|date',
            'attachments.*' => 'nullable|file|max:10240', // 10MB max per file
        ]);

        // Generate unique ticket number
        $validated['ticket_number'] = $this->generateTicketNumber();
        $validated['status'] = 'new';
        $validated['reporter_ip'] = $request->ip();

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

        // Send notification emails
        try {
            // Send confirmation to reporter
            Mail::to($ticket->reporter_email)->send(new TicketConfirmation($ticket));
            
            // Send notification to CSIRT team
            Mail::to('csirt@purwakartakab.go.id')->send(new TicketCreatedNotification($ticket));
            
        } catch (\Exception $e) {
            // Log email error but don't fail the ticket creation
            \Log::error('Failed to send ticket emails: ' . $e->getMessage());
        }

        return view('public.tickets.success', compact('ticket'));
    }

    public function show(Request $request, $ticketNumber)
    {
        // Middleware has already verified access, so we can proceed safely
        $ticket = Ticket::with(['category', 'responses' => function ($query) {
            $query->where('is_visible_to_reporter', true)->orderBy('created_at', 'asc');
        }])
        ->where('ticket_number', $ticketNumber)
        ->firstOrFail();

        return view('public.tickets.show', compact('ticket'));
    }

    public function track(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'ticket_number' => 'required|string',
                'email' => 'required|email',
            ]);

            $ticket = Ticket::where('ticket_number', $request->ticket_number)
                ->where('reporter_email', $request->email)
                ->first();

            if (!$ticket) {
                return back()->withErrors(['ticket_number' => 'Ticket not found or email does not match.']);
            }

            // Store verification in session
            session()->put('verified_ticket_' . $ticket->ticket_number, true);
            
            // Set session expiry (30 minutes)
            session()->put('verified_ticket_' . $ticket->ticket_number . '_expires', now()->addMinutes(30));

            return redirect()->route('public.tickets.show', $ticket->ticket_number);
        }

        // Pre-fill ticket number if passed from direct access attempt
        $ticketNumber = session()->pull('ticket_number', old('ticket_number'));

        return view('public.tickets.track', compact('ticketNumber'));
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
}
