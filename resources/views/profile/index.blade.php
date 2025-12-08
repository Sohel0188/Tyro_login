@extends('layouts.admin')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-5xl font-bold text-white drop-shadow-lg">Profile Settings</h2>
        <p class="text-white text-opacity-90 mt-2 flex items-center text-lg">
            <i class="fas fa-user-circle mr-2"></i>
            Manage your account settings and preferences
        </p>
    </div>

    <div class="max-w-4xl mx-auto">

            <!-- Profile Information -->
            <div class="vibrant-card rounded-2xl mb-6 hover-lift">
                <div class="px-6 py-4 border-b border-white border-opacity-10">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-user-edit mr-2 text-blue-300"></i>
                        Profile Information
                    </h2>
                    <p class="text-sm text-white text-opacity-70 mt-1">Update your account's profile information and email address.</p>
                </div>
                <div class="px-6 py-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-user mr-1"></i> Name
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                                   class="w-full px-4 py-3 border-2 border-white border-opacity-20 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-10 text-white placeholder-white placeholder-opacity-50 transition duration-200"
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-envelope mr-1"></i> Email
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                                   class="w-full px-4 py-3 border-2 border-white border-opacity-20 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-10 text-white placeholder-white placeholder-opacity-50 transition duration-200"
                                   required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 focus:ring-4 focus:ring-blue-300 transition duration-200 flex items-center space-x-2">
                                <i class="fas fa-save"></i>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                    
                    @if($errors->any())
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                                confirmButtonColor: '#3b82f6'
                            });
                        </script>
                    @endif
                </div>
            </div>

            <!-- Update Password -->
            <div class="vibrant-card rounded-2xl mb-6 hover-lift">
                <div class="px-6 py-4 border-b border-white border-opacity-10">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-lock mr-2 text-yellow-300"></i>
                        Update Password
                    </h2>
                    <p class="text-sm text-white text-opacity-70 mt-1">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <div class="px-6 py-4">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="current_password" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-lock mr-1"></i> Current Password
                            </label>
                            <input type="password" name="current_password" id="current_password" 
                                   class="w-full px-4 py-3 border-2 border-white border-opacity-20 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-10 text-white placeholder-white placeholder-opacity-50 transition duration-200"
                                   placeholder="Enter current password"
                                   required>
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-key mr-1"></i> New Password
                            </label>
                            <input type="password" name="password" id="password" 
                                   class="w-full px-4 py-3 border-2 border-white border-opacity-20 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-10 text-white placeholder-white placeholder-opacity-50 transition duration-200"
                                   placeholder="Enter new password"
                                   required>
                            @error('password')
                                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-check-circle mr-1"></i> Confirm Password
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="w-full px-4 py-3 border-2 border-white border-opacity-20 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-10 text-white placeholder-white placeholder-opacity-50 transition duration-200"
                                   placeholder="Confirm new password"
                                   required>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg hover:from-yellow-600 hover:to-orange-600 focus:ring-4 focus:ring-yellow-300 transition duration-200 flex items-center space-x-2">
                                <i class="fas fa-shield-alt"></i>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                    
                    @error('current_password')
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Password Error',
                                text: '{{ $message }}',
                                confirmButtonColor: '#3b82f6'
                            });
                        </script>
                    @enderror
                </div>
            </div>

            <!-- Password Reset Link -->
            <div class="vibrant-card rounded-2xl mb-6 hover-lift">
                <div class="px-6 py-4 border-b border-white border-opacity-10">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-key mr-2 text-purple-300"></i>
                        Password Reset
                    </h2>
                    <p class="text-sm text-white text-opacity-70 mt-1">Request a password reset link via email.</p>
                </div>
                <div class="px-6 py-4">
                    <p class="text-sm text-white text-opacity-80 mb-4">If you've forgotten your password or want to reset it via email, click the button below.</p>
                    <a href="{{ route('tyro-login.password.request') }}" class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg hover:from-purple-600 hover:to-purple-700 focus:ring-4 focus:ring-purple-300 transition duration-200">
                        <i class="fas fa-envelope"></i>
                        <span>Request Password Reset</span>
                    </a>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="vibrant-card rounded-2xl hover-lift">
                <div class="px-6 py-4 border-b border-white border-opacity-10">
                    <h2 class="text-xl font-semibold text-red-300 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Delete Account
                    </h2>
                    <p class="text-sm text-white text-opacity-70 mt-1">Permanently delete your account and all associated data.</p>
                </div>
                <div class="px-6 py-4">
                    <p class="text-sm text-white text-opacity-80 mb-4">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
                    
                    <button type="button" onclick="confirmDelete()" 
                            class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-4 focus:ring-red-300 transition duration-200 flex items-center space-x-2">
                        <i class="fas fa-trash-alt"></i>
                        <span>Delete Account</span>
                    </button>
                </div>
            </div>
    </div>
@endsection

@section('scripts')

    <!-- SweetAlert Messages -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3b82f6',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc2626'
            });
        </script>
    @endif

    <!-- SweetAlert Scripts -->
    <script>
        // Delete Account Confirmation
        function confirmDelete() {
            Swal.fire({
                title: 'Delete Account?',
                text: "This action cannot be undone. All your data will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete my account',
                cancelButtonText: 'Cancel',
                input: 'password',
                inputPlaceholder: 'Enter your password to confirm',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                preConfirm: (password) => {
                    if (!password) {
                        Swal.showValidationMessage('Password is required');
                        return false;
                    }
                    return password;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Deleting Account...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Create and submit form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("profile.destroy") }}';
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    
                    const passwordField = document.createElement('input');
                    passwordField.type = 'hidden';
                    passwordField.name = 'password';
                    passwordField.value = result.value;
                    
                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    form.appendChild(passwordField);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Logout Confirmation
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: "Are you sure you want to logout?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('tyro-login.logout') }}';
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    
                    form.appendChild(csrfToken);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
