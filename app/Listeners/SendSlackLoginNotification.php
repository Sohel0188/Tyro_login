<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Services\SlackNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSlackLoginNotification implements ShouldQueue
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
    public function handle(Login $event): void
    {
        $user = $event->user;
        $request = request();

        // Send Slack notification
        $this->slackService->sendLoginAlert($user, $request);
    }
}
