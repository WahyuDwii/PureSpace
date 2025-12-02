<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PureSpace - Masuk</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        pureblue: '#1D4ED8'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
                        0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-radius: 1.5rem;
            overflow: hidden;
            width: 100%;
            max-width: 28rem;
        }

        .input-field:focus {
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            outline: none;
        }

        .btn-login {
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="login-card bg-white">
        <div class="p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-block mb-4">
                    {{-- Ganti ikon dengan logo kamu sendiri --}}
                    <img src="{{ asset('images/logo.jpg') }}" alt="PureSpace Logo" class="w-20 h-20 mx-auto object-contain">
                </div>
                <h2 class="text-3xl font-bold text-pureblue">Masuk ke PureSpace</h2>
                <p class="text-gray-600 mt-2">Silakan login untuk melanjutkan atau membuat pemesanan Anda.</p>
            </div>

            <!-- Form -->
            <form class="space-y-6" method="POST" action="{{ route('auth.login') }}">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 text-red-500 px-4 py-3 rounded-lg">
                        <p class="font-medium">Email atau password salah!</p>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-50 text-green-500 px-4 py-3 rounded-lg">
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 mb-2 font-medium">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="input-field w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="email@example.com">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between mb-2">
                        <label for="password" class="block text-gray-700 font-medium">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800">Lupa kata sandi?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="input-field w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="••••••••">
                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-500" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                </div>

                <!-- Submit -->
                <div>
                    <button type="submit" class="btn-login w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm">
                        Masuk
                    </button>
                </div>

                <!-- Register -->
                <div class="text-center">
                    <p class="text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:text-blue-800">Daftar di sini</a>
                    </p>
                </div>
            </form>
        </div>

    <script>
        // Toggle password visibility
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
