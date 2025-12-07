# Profile System with Slack Alerts & SweetAlert2

## 🚀 Quick Start

### 1. Add Slack Webhook to .env
```env
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/WEBHOOK/URL
```

### 2. Test It
```bash
php artisan slack:test
php artisan serve
```

### 3. Visit
- Login: http://localhost:8000/login (redirects to profile after login)
- Profile: http://localhost:8000/profile
- Dashboard: http://localhost:8000/dashboard

## ✨ Features

### Slack Alerts
- 🔐 Login notifications with user info, IP, timestamp
- ⚠️ Failed login attempt alerts
- 📊 Beautiful formatted Slack messages

### Profile System
- 👤 View/edit profile (name, email)
- 🔑 Update password
- 🔗 Password reset link
- 🗑️ Delete account
- 🚪 Logout

### SweetAlert2
- ✅ Success alerts (auto-dismiss in 3s)
- ❌ Error alerts
- ❓ Confirmation dialogs
- 🔒 Password input for delete
- ⏳ Loading states

## 📋 Routes

```
GET  /dashboard              - Dashboard
GET  /profile                - Profile page
PATCH /profile               - Update profile
PUT  /profile/password       - Update password
DELETE /profile              - Delete account
POST /logout                 - Logout (tyro-login.logout)
GET  /forgot-password        - Password reset (tyro-login.password.request)
```

## 🧪 Test Commands

```bash
# Test Slack notification
php artisan slack:test

# Test with specific user
php artisan slack:test --user-id=1

# Start server
php artisan serve

# Run queue worker (optional)
php artisan queue:work
```

## 📚 Documentation

- `QUICK_START.md` - 3-minute setup
- `SLACK_SETUP.md` - Slack configuration
- `SWEETALERT_IMPLEMENTATION.md` - SweetAlert guide
- `TESTING_GUIDE.md` - Testing instructions
- `FINAL_SUMMARY.md` - Complete overview

## 🎨 SweetAlert Examples

### Success Alert
```javascript
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: 'Profile updated',
    timer: 3000
});
```

### Confirmation
```javascript
Swal.fire({
    title: 'Are you sure?',
    icon: 'warning',
    showCancelButton: true
});
```

## 🔧 Customization

### Change Alert Colors
Edit in blade files:
```javascript
confirmButtonColor: '#3b82f6'  // Blue
confirmButtonColor: '#dc2626'  // Red
```

### Change Timer
```javascript
timer: 3000  // 3 seconds
timer: 5000  // 5 seconds
```

### Customize Slack Messages
Edit `app/Services/SlackNotificationService.php`

## 🐛 Troubleshooting

### Slack Not Working
```bash
# Check webhook URL
php artisan tinker
>>> config('services.slack.webhook_url')

# Test notification
php artisan slack:test

# Check logs
tail -f storage/logs/laravel.log
```

### SweetAlert Not Showing
- Check browser console
- Verify CDN is loading
- Clear browser cache

### Profile Not Loading
```bash
# Clear caches
php artisan optimize:clear

# Check routes
php artisan route:list | grep profile
```

## ✅ Production Checklist

- [ ] Set production Slack webhook
- [ ] Configure mail settings
- [ ] Set up queue workers
- [ ] Enable HTTPS
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`

## 🎯 What You Get

✅ Real-time Slack login notifications
✅ Beautiful profile management UI
✅ SweetAlert2 for all alerts
✅ Password confirmations
✅ Auto-dismissing success messages
✅ Loading states
✅ Mobile responsive
✅ Production ready

## 📞 Support

Check documentation files for detailed guides:
- Setup issues → `QUICK_START.md`
- Slack config → `SLACK_SETUP.md`
- SweetAlert → `SWEETALERT_IMPLEMENTATION.md`
- Testing → `TESTING_GUIDE.md`

---

**Ready to use!** Just add your Slack webhook and start testing. 🎉
