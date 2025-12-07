<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use App\Services\SlackNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSlackFailedLoginNotification implements ShouldQueue
{
    protected $slackService;

    /**
     * Create the event listener.
     */
    public function __construct(SlackNotificationService $slackService)
    {
        $this->slackService = $slackService;
    }

    /**
     * Handle the event.
     */
    public function handle(Failed $event): void
    {
        $email = $event->credentials['email'] ?? 'Unknown';
        $request = request();

        // Send Slack notification for failed login
        $this->slackService->sendFailedLoginAlert($email, $request);
    }
}
