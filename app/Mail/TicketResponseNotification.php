<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketResponseNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $response;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Ticket $ticket, TicketResponse $response)
    {
        $this->ticket = $ticket;
        $this->response = $response;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Update on your incident report - ' . $this->ticket->ticket_number)
                    ->view('emails.ticket-response')
                    ->with([
                        'ticket' => $this->ticket,
                        'response' => $this->response,
                        'ticketUrl' => route('public.tickets.show', $this->ticket->ticket_number)
                    ]);
    }
}
