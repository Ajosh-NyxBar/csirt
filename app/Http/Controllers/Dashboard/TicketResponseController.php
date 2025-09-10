<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\TicketResponse;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketResponseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'content' => 'required|string',
            'internal_note' => 'nullable|string',
            'is_public' => 'boolean',
            'update_status' => 'nullable|in:assigned,in_progress,resolved,closed',
            'update_priority' => 'nullable|in:low,medium,high,critical',
            'notify_reporter' => 'boolean',
        ]);

        $ticket = Ticket::findOrFail($validated['ticket_id']);

        // Create response
        $response = TicketResponse::create([
            'ticket_id' => $validated['ticket_id'],
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'internal_note' => $validated['internal_note'],
            'is_public' => $request->has('is_public'),
        ]);

        // Update ticket status if specified
        if ($validated['update_status']) {
            $ticket->update(['status' => $validated['update_status']]);
        }

        // Update ticket priority if specified
        if ($validated['update_priority']) {
            $ticket->update(['priority' => $validated['update_priority']]);
        }

        // Send email notification if requested
        if ($request->has('notify_reporter')) {
            // TODO: Implement email notification
            // Mail::to($ticket->reporter_email)->send(new TicketResponse($ticket, $response));
        }

        return redirect()->route('dashboard.tickets.show', $ticket->ticket_number)
            ->with('success', 'Response added successfully!');
    }

    public function edit($id)
    {
        $response = TicketResponse::findOrFail($id);
        
        // Only allow editing own responses or admin
        if ($response->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        return view('dashboard.ticket-responses.edit', compact('response'));
    }

    public function update(Request $request, $id)
    {
        $response = TicketResponse::findOrFail($id);
        
        // Only allow editing own responses or admin
        if ($response->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'internal_note' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');
        $validated['updated_at'] = now();

        $response->update($validated);

        return redirect()->route('dashboard.tickets.show', $response->ticket->ticket_number)
            ->with('success', 'Response updated successfully!');
    }

    public function destroy($id)
    {
        $response = TicketResponse::findOrFail($id);
        
        // Only allow deleting own responses or admin
        if ($response->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        $ticketNumber = $response->ticket->ticket_number;
        $response->delete();

        return redirect()->route('dashboard.tickets.show', $ticketNumber)
            ->with('success', 'Response deleted successfully!');
    }
}
