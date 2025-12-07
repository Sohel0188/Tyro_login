# Redirect Configuration

## After Login Redirect

Users are now redirected to the **profile page** after successful login instead of the dashboard.

### Configuration

**In `.env`:**
```env
TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/profile
TYRO_LOGIN_REDIRECT_AFTER_REGISTER=/profile
```

**In `config/tyro-login.php`:**
```php
'redirects' => [
    'after_login' => env('TYRO_LOGIN_REDIRECT_AFTER_LOGIN', '/profile'),
    'after_logout' => env('TYRO_LOGIN_REDIRECT_AFTER_LOGOUT', '/login'),
    'after_register' => env('TYRO_LOGIN_REDIRECT_AFTER_REGISTER', '/profile'),
    'after_email_verification' => env('TYRO_LOGIN_REDIRECT_AFTER_EMAIL_VERIFICATION', '/login'),
],
```

## User Flow

1. User visits `/login`
2. User enters credentials
3. **Slack notification sent** (login alert)
4. User redirected to `/profile` ✅
5. **SweetAlert success message** shows (optional)

## Change Redirect Destination

To redirect to a different page after login, update `.env`:

### Redirect to Dashboard
```env
TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/dashboard
```

### Redirect to Home
```env
TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/
```

### Redirect to Custom Page
```env
TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/my-custom-page
```

## Clear Config Cache

After changing redirect settings, clear the config cache:

```bash
php artisan config:clear
```

## All Redirect Options

```env
# After successful login
TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/profile

# After logout
TYRO_LOGIN_REDIRECT_AFTER_LOGOUT=/login

# After registration
TYRO_LOGIN_REDIRECT_AFTER_REGISTER=/profile

# After email verification
TYRO_LOGIN_REDIRECT_AFTER_EMAIL_VERIFICATION=/login
```

## Current Setup

✅ **Login** → `/profile`
✅ **Register** → `/profile`
✅ **Logout** → `/login`
✅ **Email Verification** → `/login`

This provides a seamless experience where users immediately see their profile after logging in!
