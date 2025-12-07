# 🚀 Quick Start Guide

## Setup in 3 Minutes

### Step 1: Configure Slack (2 minutes)

1. Go to https://api.slack.com/apps
2. Click "Create New App" → "From scratch"
3. Name it "Login Alerts" and select your workspace
4. Click "Incoming Webhooks" → Toggle ON
5. Click "Add New Webhook to Workspace"
6. Select a channel and copy the webhook URL

### Step 2: Update .env (30 seconds)

Add this line to your `.env` file:

```env
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/WEBHOOK/URL
```

Replace with your actual webhook URL from Step 1.

### Step 3: Test It (30 seconds)

```bash
# Test Slack notification
php artisan slack:test

# Start your app
php artisan serve

# Visit http://localhost:8000/login and log in
# After login, you'll be redirected to /profile
```

That's it! Check your Slack channel for the login notification. 🎉

## What You Get

### 🔔 Slack Notifications
- Login success alerts with user info, IP, and timestamp
- Failed login attempt warnings
- Beautiful formatted messages

### 👤 Profile System with SweetAlert2
- View/edit profile at `/profile`
- Update password
- Password reset link
- Delete account with confirmation
- Logout with confirmation
- Beautiful SweetAlert2 popups for all actions
- Auto-dismissing success messages
- Error handling with styled alerts

### 🛣️ Routes
- `/dashboard` - Main dashboard
- `/profile` - User profile
- `/logout` - Logout
- `/password/reset` - Password reset

## Quick Commands

```bash
# Test Slack notification
php artisan slack:test

# Start development server
php artisan serve

# Run queue worker (optional, for better performance)
php artisan queue:work

# Clear caches
php artisan optimize:clear
```

## URLs to Visit

After logging in:
- Dashboard: http://localhost:8000/dashboard
- Profile: http://localhost:8000/profile

## Need Help?

- Full setup guide: `SLACK_SETUP.md`
- Testing guide: `TESTING_GUIDE.md`
- Implementation details: `IMPLEMENTATION_SUMMARY.md`
- SweetAlert guide: `SWEETALERT_IMPLEMENTATION.md`

## Troubleshooting

**Slack not working?**
- Check `SLACK_WEBHOOK_URL` in `.env`
- Run `php artisan slack:test` to verify
- Check logs: `storage/logs/laravel.log`

**Profile not loading?**
- Make sure you're logged in
- Clear cache: `php artisan optimize:clear`

**Password reset not working?**
- Configure mail settings in `.env`
- Check `config/tyro-login.php`

## Production Checklist

Before deploying:
- [ ] Set production Slack webhook
- [ ] Configure mail settings
- [ ] Set up queue workers
- [ ] Enable HTTPS
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`

Enjoy your new login alert system! 🎊
