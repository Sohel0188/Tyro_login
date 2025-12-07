<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SlackNotificationService;
use App\Models\User;

class TestSlackNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test {--user-id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack login notification';

    /**
     * Execute the console command.
     */
    public function handle(SlackNotificationService $slackService)
    {
        $userId = $this->option('user-id');
        
        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found!");
            return 1;
        }

        $this->info("Testing Slack notification for user: {$user->name} ({$user->email})");
        
        $result = $slackService->sendLoginAlert($user, request());
        
        if ($result) {
            $this->info('✅ Slack notification sent successfully!');
            $this->info('Check your Slack channel for the message.');
            return 0;
        } else {
            $this->error('❌ Failed to send Slack notification.');
            $this->error('Check your SLACK_WEBHOOK_URL in .env file.');
            $this->error('Also check storage/logs/laravel.log for details.');
            return 1;
        }
    }
}
