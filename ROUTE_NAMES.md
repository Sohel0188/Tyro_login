# Route Names Reference

## Profile Routes

```php
// Profile Management
Route::get('/profile')                  -> profile.index
Route::patch('/profile')                -> profile.update
Route::put('/profile/password')         -> profile.password.update
Route::delete('/profile')               -> profile.destroy

// Dashboard
Route::get('/dashboard')                -> dashboard
```

## Tyro-Login Package Routes

```php
// Authentication
Route::get('/login')                    -> tyro-login.login
Route::post('/login')                   -> tyro-login.login.post
Route::post('/logout')                  -> tyro-login.logout
Route::get('/register')                 -> tyro-login.register
Route::post('/register')                -> tyro-login.register.post

// Password Reset
Route::get('/forgot-password')          -> tyro-login.password.request
Route::post('/forgot-password')         -> tyro-login.password.email
Route::get('/reset-password/{token}')   -> tyro-login.password.reset
Route::post('/reset-password')          -> tyro-login.password.update
```

## Usage in Blade Templates

### Logout
```blade
<a href="{{ route('tyro-login.logout') }}">Logout</a>

<!-- Or with form -->
<form method="POST" action="{{ route('tyro-login.logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
```

### Password Reset
```blade
<a href="{{ route('tyro-login.password.request') }}">Forgot Password?</a>
```

### Profile
```blade
<a href="{{ route('profile.index') }}">My Profile</a>

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')
    <!-- form fields -->
</form>
```

### Dashboard
```blade
<a href="{{ route('dashboard') }}">Dashboard</a>
```

## Usage in Controllers

### Redirects
```php
// Redirect to profile
return redirect()->route('profile.index');

// Redirect to dashboard
return redirect()->route('dashboard');

// Redirect to login
return redirect()->route('tyro-login.login');

// Redirect to password reset
return redirect()->route('tyro-login.password.request');
```

### URL Generation
```php
// Get profile URL
$url = route('profile.index');

// Get logout URL
$url = route('tyro-login.logout');
```

## Check All Routes

```bash
# List all routes
php artisan route:list

# Filter by name
php artisan route:list --name=profile
php artisan route:list --name=tyro-login
php artisan route:list --name=password

# Filter by method
php artisan route:list --method=GET
php artisan route:list --method=POST
```

## Common Issues

### Route Not Found Error

If you get `Route [logout] not defined`, use the full route name:

❌ Wrong:
```blade
{{ route('logout') }}
```

✅ Correct:
```blade
{{ route('tyro-login.logout') }}
```

### Password Reset Route

❌ Wrong:
```blade
{{ route('password.request') }}
```

✅ Correct:
```blade
{{ route('tyro-login.password.request') }}
```

## Route Middleware

```php
// Profile routes use 'auth' middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', ...)->name('profile.index');
    Route::get('/dashboard', ...)->name('dashboard');
});

// Tyro-Login routes use 'web' middleware
// Configured in config/tyro-login.php
'routes' => [
    'middleware' => ['web'],
],
```

## Testing Routes

```bash
# Test in tinker
php artisan tinker

# Check if route exists
>>> route('profile.index')
=> "http://localhost:8000/profile"

>>> route('tyro-login.logout')
=> "http://localhost:8000/logout"
```
