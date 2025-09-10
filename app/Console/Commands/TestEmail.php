<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Mail\TicketCreatedNotification;
use App\Mail\TicketConfirmation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email {type=notification}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email notifications for tickets';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->argument('type');
        $ticket = Ticket::first();
        
        if (!$ticket) {
            $this->error('No tickets found in database!');
            return 1;
        }
        
        $this->info("Testing email with ticket: {$ticket->ticket_number}");
        
        try {
            if ($type === 'notification') {
                $this->info('Sending notification to CSIRT team...');
                Mail::to('csirt@purwakartakab.go.id')->send(new TicketCreatedNotification($ticket));
                $this->info('✅ CSIRT notification email sent successfully!');
            } elseif ($type === 'confirmation') {
                $this->info('Sending confirmation to reporter...');
                Mail::to($ticket->reporter_email)->send(new TicketConfirmation($ticket));
                $this->info('✅ Reporter confirmation email sent successfully!');
            } elseif ($type === 'both') {
                $this->info('Sending both emails...');
                Mail::to($ticket->reporter_email)->send(new TicketConfirmation($ticket));
                Mail::to('csirt@purwakartakab.go.id')->send(new TicketCreatedNotification($ticket));
                $this->info('✅ Both emails sent successfully!');
            } else {
                $this->error('Invalid type. Use: notification, confirmation, or both');
                return 1;
            }
            
            $this->info('Check your mail logs or configured mail driver for the emails.');
            
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
