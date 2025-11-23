<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\TeamInvitation;

class SendInvitationEmail implements ShouldQueue
{
    use Queueable;

    protected $email;
    protected $teamName;
    protected $inviteUrl;

    /**
     * Create a new job instance.
     */
    public function __construct($email, $teamName, $inviteUrl)
    {
        $this->email = $email;
        $this->teamName = $teamName;
        $this->inviteUrl = $inviteUrl;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new TeamInvitation($this->teamName, $this->inviteUrl));
    }
}
