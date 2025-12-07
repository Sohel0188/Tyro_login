# Testing Guide - Slack Login Alerts & Profile System

## Quick Test Commands

### 1. Test Slack Notification (Without Login)

```bash
php artisan slack:test
```

Or test with a specific user:
```bash
php artisan slack:test --user-id=1
```

This sends a test notification to Slack without requiring an actual login.

### 2. Test Full Login Flow

1. Start the Laravel server:
   ```bash
   php artisan serve
   ```

2. Visit: `http://localhost:8000/login`

3. Log in with your credentials

4. Check your Slack channel for the notification

5. You should be redirected to `/dashboard`

### 3. Test Profile System

Visit: `http://localhost:8000/profile`

**Test Cases:**

✅ **Update Profile Information**
- Change name and email
- Submit form
- Verify success message

✅ **Update Password**
- Enter current password
- Enter new password
- Confirm new password
- Submit form
- Verify success message

✅ **Password Reset Link**
- Click "Request Password Reset" button
- Should redirect to password reset page

✅ **Delete Account**
- Click "Delete Account" button
- Enter password in modal
- Confirm deletion
- Verify account is deleted and logged out

✅ **Logout**
- Click logout button in navigation
- Verify redirect to login page

## Verification Checklist

### Slack Integration

- [ ] Webhook URL configured in `.env`
- [ ] Test command sends notification successfully
- [ ] Login triggers Slack notification
- [ ] Notification shows correct user information
- [ ] Notification shows IP address and timestamp
- [ ] Failed login attempts send alerts (test with wrong password)

### Profile System

- [ ] Profile page loads at `/profile`
- [ ] User information displays correctly
- [ ] Profile update works
- [ ] Email validation prevents duplicates
- [ ] Password update requires current password
- [ ] Password confirmation works
- [ ] Password reset link redirects correctly
- [ ] Account deletion requires password
- [ ] Account deletion logs user out
- [ ] Logout button works
- [ ] All forms show validation errors
- [ ] Success messages display correctly

### Routes

- [ ] `/dashboard` - Shows dashboard (auth required)
- [ ] `/profile` - Shows profile page (auth required)
- [ ] `/login` - Shows login page
- [ ] `/logout` - Logs out user
- [ ] `/password/reset` - Shows password reset form

## Testing Failed Login Alerts

1. Go to login page
2. Enter valid email but wrong password
3. Submit form
4. Check Slack for failed login alert
5. Alert should show:
   - Email attempted
   - IP address
   - Timestamp

## Testing with Queue

If using queues for better performance:

1. Start queue worker:
   ```bash
   php artisan queue:work
   ```

2. Log in to the application

3. Notification will be processed in background

4. Check queue jobs:
   ```bash
   php artisan queue:failed
   ```

## Troubleshooting Tests

### Slack Test Command Fails

**Check:**
1. `SLACK_WEBHOOK_URL` is set in `.env`
2. Webhook URL is valid and active
3. User with ID exists in database
4. Check logs: `storage/logs/laravel.log`

**Fix:**
```bash
# Verify webhook URL
php artisan tinker
>>> config('services.slack.webhook_url')

# Check if user exists
>>> \App\Models\User::find(1)
```

### Profile Page Not Loading

**Check:**
1. User is logged in
2. Route exists: `php artisan route:list | grep profile`
3. View file exists: `resources/views/profile/index.blade.php`

**Fix:**
```bash
# Clear caches
php artisan route:clear
php artisan view:clear
php artisan config:clear
```

### Password Reset Not Working

**Check:**
1. Mail configuration in `.env`
2. Tyro-login package is installed
3. Password reset routes exist

**Fix:**
```bash
# Check mail config
php artisan tinker
>>> config('mail.mailer')

# List password reset routes
php artisan route:list | grep password
```

## Manual Testing with Tinker

### Test Slack Service Directly

```bash
php artisan tinker
```

```php
// Get the service
$slack = app(\App\Services\SlackNotificationService::class);

// Get a user
$user = \App\Models\User::first();

// Send test notification
$slack->sendLoginAlert($user, request());

// Test failed login alert
$slack->sendFailedLoginAlert('test@example.com', request());
```

### Test Profile Controller

```bash
php artisan tinker
```

```php
// Get authenticated user
$user = \App\Models\User::first();
auth()->login($user);

// Test profile update
$controller = app(\App\Http\Controllers\ProfileController::class);
```

## Expected Results

### Successful Login Notification

Slack message should contain:
- 🔐 Header: "User Login Notification"
- User name and email
- IP address
- Timestamp
- User agent (browser info)
- Footer: "✅ Login successful"

### Failed Login Notification

Slack message should contain:
- ⚠️ Header: "Failed Login Attempt"
- Email attempted
- IP address
- Timestamp

### Profile Page

Should display:
- Navigation with user name
- Profile information form (name, email)
- Password update form
- Password reset link
- Delete account section
- Success messages after updates

## Performance Testing

### Test Queue Performance

```bash
# Start queue worker
php artisan queue:work

# In another terminal, monitor queue
watch -n 1 'php artisan queue:work --once'

# Log in multiple times and watch queue process jobs
```

### Test Without Queue

```bash
# Stop queue worker
# Log in and measure response time
# Notification will be sent synchronously
```

## Security Testing

### Test Authentication

- [ ] Cannot access `/profile` without login
- [ ] Cannot access `/dashboard` without login
- [ ] Logout invalidates session
- [ ] CSRF protection on all forms

### Test Password Security

- [ ] Current password required for password change
- [ ] Password confirmation required
- [ ] Password hashed in database
- [ ] Account deletion requires password

### Test Input Validation

- [ ] Email must be valid format
- [ ] Email must be unique
- [ ] Name is required
- [ ] Password meets minimum requirements

## Success Criteria

All tests pass when:
- ✅ Slack notifications send on login
- ✅ Failed login alerts work
- ✅ Profile page loads and displays correctly
- ✅ All profile updates work
- ✅ Password changes work
- ✅ Account deletion works
- ✅ Logout works
- ✅ All routes are protected
- ✅ Validation works on all forms
- ✅ No errors in Laravel logs

## Next Steps After Testing

1. Configure production Slack webhook
2. Set up queue workers on production
3. Configure email for password resets
4. Add additional profile fields if needed
5. Customize Slack message format
6. Add rate limiting for login attempts
7. Set up monitoring for failed logins
