<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SlackNotificationService;
use Symfony\Component\HttpFoundation\Response;

class SlackLoginNotification
{
    protected $slackService;

    public function __construct(SlackNotificationService $slackService)
    {
        $this->slackService = $slackService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Check if user just logged in
        if (Auth::check() && $request->session()->has('login_notification_sent') === false) {
            $user = Auth::user();
            
            // Send Slack notification
            $this->slackService->sendLoginAlert($user, $request);
            
            // Mark notification as sent for this session
            $request->session()->put('login_notification_sent', true);
        }

        return $response;
    }
}
