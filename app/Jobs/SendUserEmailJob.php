<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
class SendUserEmailJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;
     public $user;
    /**
     * Create a new job instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         Mail::raw('User status changed or registered', function($mail){
            $mail->to($this->user->email)
                 ->subject('User Notification');
        });
    }
}
