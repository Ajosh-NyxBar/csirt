<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyTicketAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $ticketNumber = $request->route('ticket_number');
        
        if (!$ticketNumber) {
            return redirect()->route('public.tickets.track');
        }
        
        $sessionKey = 'verified_ticket_' . $ticketNumber;
        $expiryKey = 'verified_ticket_' . $ticketNumber . '_expires';
        
        // Check if session exists and is not expired
        if (!session()->has($sessionKey) || 
            (session()->has($expiryKey) && now()->gt(session($expiryKey)))) {
            
            // Clear expired session
            session()->forget([$sessionKey, $expiryKey]);
            
            // Redirect to track page with pre-filled ticket number
            return redirect()->route('public.tickets.track')
                ->with('ticket_number', $ticketNumber)
                ->with('error', 'Please verify your email to access this ticket.');
        }
        
        return $next($request);
    }
}
