<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SlackNotificationService
{
    protected $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = config('services.slack.webhook_url');
    }

    /**
     * Send login notification to Slack
     */
    public function sendLoginAlert($user, $request)
    {
        if (!$this->webhookUrl) {
            Log::warning('Slack webhook URL not configured');
            return false;
        }

        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();
        $timestamp = now()->format('Y-m-d H:i:s');

        $message = [
            'text' => '🔐 New Login Alert',
            'blocks' => [
                [
                    'type' => 'header',
                    'text' => [
                        'type' => 'plain_text',
                        'text' => '🔐 User Login Notification',
                        'emoji' => true
                    ]
                ],
                [
                    'type' => 'section',
                    'fields' => [
                        [
                            'type' => 'mrkdwn',
                            'text' => "*User:*\n{$user->name}"
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Email:*\n{$user->email}"
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*IP Address:*\n{$ipAddress}"
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Time:*\n{$timestamp}"
                        ]
                    ]
                ],
                [
                    'type' => 'section',
                    'text' => [
                        'type' => 'mrkdwn',
                        'text' => "*User Agent:*\n```{$userAgent}```"
                    ]
                ],
                [
                    'type' => 'divider'
                ],
                [
                    'type' => 'context',
                    'elements' => [
                        [
                            'type' => 'mrkdwn',
                            'text' => '✅ Login successful | ' . config('app.name')
                        ]
                    ]
                ]
            ]
        ];

        try {
            $response = Http::post($this->webhookUrl, $message);
            
            if ($response->successful()) {
                Log::info('Slack login notification sent successfully', ['user_id' => $user->id]);
                return true;
            }
            
            Log::error('Failed to send Slack notification', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('Slack notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send failed login attempt notification
     */
    public function sendFailedLoginAlert($email, $request)
    {
        if (!$this->webhookUrl) {
            return false;
        }

        $ipAddress = $request->ip();
        $timestamp = now()->format('Y-m-d H:i:s');

        $message = [
            'text' => '⚠️ Failed Login Attempt',
            'blocks' => [
                [
                    'type' => 'header',
                    'text' => [
                        'type' => 'plain_text',
                        'text' => '⚠️ Failed Login Attempt',
                        'emoji' => true
                    ]
                ],
                [
                    'type' => 'section',
                    'fields' => [
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Email:*\n{$email}"
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*IP Address:*\n{$ipAddress}"
                        ],
                        [
                            'type' => 'mrkdwn',
                            'text' => "*Time:*\n{$timestamp}"
                        ]
                    ]
                ]
            ]
        ];

        try {
            Http::post($this->webhookUrl, $message);
            return true;
        } catch (\Exception $e) {
            Log::error('Slack failed login notification error: ' . $e->getMessage());
            return false;
        }
    }
}
