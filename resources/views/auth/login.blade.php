<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-gradient-to-br from-cyan-400 to-purple-500 rounded-full flex items-center justify-center mb-6 shadow-lg">
                <i class="fas fa-boxes text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-bold text-white">Inventory System</h2>
            <p class="mt-3 text-sm text-gray-300">Kelola stok barang dengan mudah</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-white/20">
            <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-100 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required
                               value="{{ old('email') }}"
                               class="block w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 @error('email') border-red-500 @enderror transition"
                               placeholder="Masukkan email Anda">
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-300"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-100 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="block w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition"
                               placeholder="Masukkan password Anda">
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" onclick="togglePassword()">
                            <i id="password-icon" class="fas fa-eye text-gray-300 hover:text-white"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                           class="h-4 w-4 bg-white/10 border-white/20 rounded text-cyan-400 focus:ring-cyan-400">
                    <label for="remember" class="ml-2 block text-sm text-gray-300">
                        Ingat saya
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:from-cyan-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-400 transition-all shadow-lg">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-sign-in-alt"></i>
                        </span>
                        Masuk
                    </button>
                </div>

                <!-- General Error -->
                @if ($errors->any() && !$errors->has('email'))
                <div class="rounded-lg bg-red-500/20 border border-red-500/50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-300"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-200">
                                @foreach ($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>

        <!-- Demo Accounts Info -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Akun Demo</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center p-2 bg-blue-50 rounded">
                    <span class="font-medium">Super Admin</span>
                    <code class="text-xs bg-white px-2 py-1 rounded">superadmin@inventory.com</code>
                </div>
                <div class="flex justify-between items-center p-2 bg-green-50 rounded">
                    <span class="font-medium">Admin Gudang</span>
                    <code class="text-xs bg-white px-2 py-1 rounded">admingudang@inventory.com</code>
                </div>
                <div class="flex justify-between items-center p-2 bg-purple-50 rounded">
                    <span class="font-medium">Kasir</span>
                    <code class="text-xs bg-white px-2 py-1 rounded">kasir@inventory.com</code>
                </div>
                <p class="text-xs text-gray-500 text-center mt-3">
                    Password untuk semua akun: <code class="bg-gray-100 px-1 rounded">password</code>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash text-gray-400 hover:text-gray-600';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye text-gray-400 hover:text-gray-600';
            }
        }

        // Auto-focus email field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });

        // Enter key support
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
                document.querySelector('button[type="submit"]').click();
            }
        });
    </script>
</body>
</html>