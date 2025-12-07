# Slack Login Alert System Setup

This application includes a Slack notification system that sends alerts whenever users log in or fail to log in.

## Features

- ✅ Real-time login notifications to Slack
- ✅ Failed login attempt alerts
- ✅ User information (name, email, IP, timestamp)
- ✅ User agent tracking
- ✅ Beautiful formatted Slack messages with blocks

## Setup Instructions

### 1. Create a Slack Incoming Webhook

1. Go to your Slack workspace
2. Navigate to: https://api.slack.com/apps
3. Click "Create New App" → "From scratch"
4. Name your app (e.g., "Login Alerts") and select your workspace
5. In the left sidebar, click "Incoming Webhooks"
6. Toggle "Activate Incoming Webhooks" to ON
7. Click "Add New Webhook to Workspace"
8. Select the channel where you want to receive notifications
9. Copy the Webhook URL (looks like: `https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXX`)

### 2. Configure Your Application

Add the webhook URL to your `.env` file:

```env
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/WEBHOOK/URL
```

### 3. Test the Integration

1. Start your Laravel application
2. Log in to your account
3. Check your Slack channel for the login notification

## Notification Types

### Successful Login Notification

When a user successfully logs in, Slack receives:
- 🔐 User Login Notification header
- User name and email
- IP address
- Timestamp
- User agent (browser/device info)

### Failed Login Notification

When a login attempt fails, Slack receives:
- ⚠️ Failed Login Attempt header
- Email used for login attempt
- IP address
- Timestamp

## How It Works

The system uses Laravel's event system:

1. **Login Event**: When `Illuminate\Auth\Events\Login` fires, the `SendSlackLoginNotification` listener sends a notification
2. **Failed Login Event**: When `Illuminate\Auth\Events\Failed` fires, the `SendSlackFailedLoginNotification` listener sends an alert

These listeners are registered in `app/Providers/AppServiceProvider.php`

## Customization

### Modify Notification Messages

Edit `app/Services/SlackNotificationService.php` to customize:
- Message format
- Fields displayed
- Colors and emojis
- Additional information

### Disable Notifications

To temporarily disable Slack notifications:
1. Remove the `SLACK_WEBHOOK_URL` from `.env`
2. Or comment out the event listeners in `AppServiceProvider.php`

### Queue Notifications (Recommended for Production)

The listeners implement `ShouldQueue`, so they'll automatically be queued if you have a queue worker running:

```bash
php artisan queue:work
```

This prevents login delays while sending Slack notifications.

## Troubleshooting

### Notifications Not Sending

1. Check that `SLACK_WEBHOOK_URL` is set in `.env`
2. Verify the webhook URL is correct
3. Check Laravel logs: `storage/logs/laravel.log`
4. Ensure your server can make outbound HTTPS requests

### Testing Manually

You can test the Slack service directly in `tinker`:

```bash
php artisan tinker
```

```php
$service = app(\App\Services\SlackNotificationService::class);
$user = \App\Models\User::first();
$service->sendLoginAlert($user, request());
```

## Security Notes

- Webhook URLs should be kept secret (never commit to version control)
- Consider rate limiting login attempts to prevent spam
- Monitor failed login attempts for security threats
- Use environment variables for all sensitive configuration

## Profile System

The application also includes a complete profile management system:

- View and edit profile information
- Update password
- Request password reset via email
- Delete account
- Logout functionality

Access the profile at: `/profile`

## Routes

- `GET /profile` - View profile
- `PATCH /profile` - Update profile information
- `PUT /profile/password` - Update password
- `DELETE /profile` - Delete account
- `POST /logout` - Logout
- `GET /password/reset` - Request password reset

All profile routes are protected by the `auth` middleware.
