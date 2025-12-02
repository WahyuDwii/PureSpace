<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PureSpace - Booking Layanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#1d4ed8',
                        dark: '#1e293b',
                        light: '#f8fafc',
                        orange: {
                            500: '#f97316',
                            600: '#ea580c'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'float': 'float 3s ease-in-out infinite',
                        'spin-slow': 'spin 1.5s linear infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        spin: {
                            '0%': { transform: 'rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg)' },
                        }
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            scroll-behavior: smooth;
        }

        .booking-card {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-radius: 20px;
            overflow: hidden;
        }

        .input-field {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            width: 100%;
            font-size: 1rem;
            color: #4a5568;
            transition: all 0.2s ease-in-out;
        }

        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }

        .calendar-day {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
        }

        .calendar-day:hover {
            background: #e5e7eb;
        }

        .calendar-day.selected {
            background: #3B82F6;
            color: white;
        }

        /* Dropdown specific styles */
        .dropdown-container {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            border-radius: 0.5rem;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
            width: 100%;
            border: none;
            background: none;
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu.show {
            display: block;
        }

        .user-dropdown-button {
            background-color: #3B82F6;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
            border: none;
        }

        .user-dropdown-button:hover {
            background-color: #2563eb;
        }

        /* Mobile menu styles */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: white;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            position: absolute;
            width: 100%;
            top: 64px;
            left: 0;
            z-index: 40;
        }

        .mobile-menu.active {
            max-height: 500px;
            transition: max-height 0.5s ease-in;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Payment method selection styles */
        .payment-method-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .payment-method-card:hover {
            border-color: #93c5fd;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        .payment-method-card.selected-payment {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
            background-color: #e0f2fe;
        }

        /* Modal styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.show-modal {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transform: translateY(-20px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .modal-overlay.show-modal .modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        /* Step Indicator Styles */
        .step-indicators-container {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2.5rem;
            padding-top: 1rem;
        }

        .progress-line {
            position: absolute;
            top: 40px;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #e5e7eb;
            z-index: 0;
            width: 100%;
        }

        .progress-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #3B82F6;
            width: 0%;
            transition: width 0.5s ease-in-out;
            border-radius: 2px;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .step-indicator {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            font-weight: 600;
            font-size: 1.1rem;
            transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease, border-color 0.3s ease;
            border: 2px solid #e5e7eb;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .step-indicator.active {
            background: #3B82F6;
            color: white;
            border-color: #3B82F6;
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        }

        .step-indicator.completed {
            background: #10B981;
            color: white;
            border-color: #10B981;
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }

        .step-text {
            margin-top: 0.75rem;
            text-align: center;
            font-size: 0.95rem;
            font-weight: 500;
            color: #4b5563;
            transition: color 0.3s ease;
        }

        .step-item.active .step-text,
        .step-item.completed .step-text {
            color: #1f2937;
            font-weight: 600;
        }

        /* Google Maps Styles */
        .map-container {
            width: 100%;
            height: 250px;
            border-radius: 0.75rem;
            margin-top: 1rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Service Selection Styles */
        .service-option {
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .service-option:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
        }

        .service-option.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        /* Custom Time Input Styles */
        .time-input-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            justify-content: center;
        }

        .time-input-wrapper {
            position: relative;
            display: inline-block;
        }

        .time-input {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem;
            font-size: 1rem;
            width: 120px;
            text-align: center;
            background-color: white;
            cursor: pointer;
        }

        .time-input[readonly] {
            background-color: #f9fafb;
            cursor: not-allowed;
        }

        .time-separator {
            font-size: 1.2rem;
            font-weight: bold;
            color: #6b7280;
        }

        /* Custom dropdown untuk jam */
        .time-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 10;
            max-height: 200px;
            overflow-y: auto;
            display: none;
        }

        .time-dropdown.show {
            display: block;
        }

        .time-option {
            padding: 0.5rem;
            text-align: center;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
        }

        .time-option:hover {
            background-color: #f8fafc;
        }

        .time-option:last-child {
            border-bottom: none;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.5);
        }

        .btn-cta-orange {
            background-color: #f97316;
            transition: all 0.3s ease;
        }

        .btn-cta-orange:hover {
            background-color: #ea580c;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.5);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-4 sm:px-6 py-5">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div class="text-3xl font-extrabold text-blue-600">
                        PureSpace
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}"
                        class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Beranda</a>
                    <a href="{{ route('home') }}#services"
                        class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Layanan</a>
                    <a href="{{ route('home') }}#about"
                        class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Tentang Kami</a>
                    <a href="{{ route('home') }}#testimonials"
                        class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Testimoni</a>
                    <a href="{{ route('home') }}#contact"
                        class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Kontak</a>

                    @auth
                        <div class="dropdown-container ml-4">
                            <button id="userMenuButtonDesktop" class="user-dropdown-button">
                                {{ Auth::user()->name }} <i class="fas fa-caret-down ml-2"></i>
                            </button>
                            <div id="userDropdownDesktop" class="dropdown-menu">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}"
                            class="btn-primary text-white px-5 py-2 rounded-lg font-semibold ml-4">Login</a>
                    @endguest
                </div>
                <div class="md:hidden flex items-center">
                    @auth
                        <div class="dropdown-container mr-4">
                            <button id="userMenuButtonMobile" class="user-dropdown-button">
                                {{ Auth::user()->name }} <i class="fas fa-caret-down ml-2 text-sm"></i>
                            </button>
                            <div id="userDropdownMobile" class="dropdown-menu">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-3 text-gray-700 hover:bg-blue-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="text-blue-600 font-semibold mr-4">Login</a>
                    @endguest

                    <button class="outline-none mobile-menu-button">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="mobile-menu md:hidden">
                <ul class="pt-2 pb-4">
                    <li><a href="{{ route('home') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Beranda</a>
                    </li>
                    <li><a href="{{ route('home') }}#services"
                            class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Layanan</a></li>
                    <li><a href="{{ route('home') }}#about"
                            class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#testimonials"
                            class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Testimoni</a></li>
                    <li><a href="{{ route('home') }}#contact"
                            class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pt-24">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Booking Layanan Pembersihan</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Pilih layanan pembersihan rumah profesional dari PureSpace dan
                dapatkan rumah bersih berkilau tanpa repot!</p>
        </div>

        <!-- Booking Process -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Side - Booking Steps -->
            <div class="w-full lg:w-2/3">
                <form id="bookingForm" action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <div class="booking-card bg-white p-6 mb-8">
                        <!-- Step Indicators -->
                        <div class="step-indicators-container" id="stepIndicatorsContainer">
                            <div class="progress-line">
                                <div class="progress-fill" id="progressFill"></div>
                            </div>

                            <div class="step-item" data-step="1">
                                <div id="stepIndicator1" class="step-indicator active">
                                    <span>1</span>
                                </div>
                                <p class="step-text font-semibold text-gray-800">Layanan</p>
                            </div>
                            <div class="step-item" data-step="2">
                                <div id="stepIndicator2" class="step-indicator">
                                    <span>2</span>
                                </div>
                                <p class="step-text">Detail</p>
                            </div>
                            <div class="step-item" data-step="3">
                                <div id="stepIndicator3" class="step-indicator">
                                    <span>3</span>
                                </div>
                                <p class="step-text">Jadwal</p>
                            </div>
                            <div class="step-item" data-step="4">
                                <div id="stepIndicator4" class="step-indicator">
                                    <span>4</span>
                                </div>
                                <p class="step-text">Pembayaran</p>
                            </div>
                        </div>

                        <!-- Step 1: Pilih Layanan -->
                        <div class="mb-8" id="step1">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pilih Layanan</h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <!-- Pembersihan Rutin -->
                                <div class="service-option" data-service="regular">
                                    <div class="service-icon bg-blue-100">
                                        <i class="fas fa-home text-blue-600 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold mb-2">Pembersihan Rutin</h3>
                                    <p class="text-gray-600 mb-4">Layanan pembersihan rutin untuk menjaga rumah Anda selalu bersih dan nyaman.</p>
                                    <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 100.000/sesi</div>
                                </div>

                                <!-- Pembersihan Mendalam -->
                                <div class="service-option" data-service="deep">
                                    <div class="service-icon bg-green-100">
                                        <i class="fas fa-broom text-green-600 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold mb-2">Pembersihan Mendalam</h3>
                                    <p class="text-gray-600 mb-4">Pembersihan menyeluruh untuk semua sudut rumah Anda,
                                        termasuk area yang sering terlewatkan.</p>
                                    <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 200.000/sesi</div>
                                </div>

                                <!-- Pembersihan Perabot & Furnitur -->
                                <div class="service-option" data-service="furniture">
                                    <div class="service-icon bg-purple-100">
                                        <i class="fas fa-couch text-purple-600 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold mb-2">Pembersihan Perabot & Furnitur</h3>
                                    <p class="text-gray-600 mb-4">Layanan khusus untuk membersihkan dan merawat perabot
                                        rumah seperti sofa, kasur, dan tirai.</p>
                                    <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 250.000/sesi</div>
                                </div>

                                <!-- Paket Premium -->
                                <div class="service-option" data-service="premium">
                                    <div class="service-icon bg-orange-100">
                                        <i class="fas fa-crown text-orange-600 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold mb-2">Paket Premium</h3>
                                    <p class="text-gray-600 mb-4">Paket lengkap termasuk semua layanan dengan tambahan
                                        perawatan khusus dan pengharum premium.</p>
                                    <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 400.000/sesi</div>
                                </div>
                            </div>
                            <input type="hidden" id="selectedService" name="service_type" required>
                        </div>

                        <!-- Step 2: Detail Pemesanan -->
                        <div class="mb-8 hidden" id="step2">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Pemesanan</h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="nama_lengkap" class="block text-gray-700 mb-2 font-medium">Nama
                                        Lengkap</label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="input-field"
                                        placeholder="Nama lengkap Anda"
                                        value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 mb-2 font-medium">Email</label>
                                    <input type="email" id="email" name="email" class="input-field"
                                        placeholder="email@example.com"
                                        value="{{ Auth::check() ? Auth::user()->email : '' }}" required>
                                </div>
                                <div>
                                    <label for="nomor_telepon" class="block text-gray-700 mb-2 font-medium">Nomor
                                        Telepon</label>
                                    <input type="tel" id="nomor_telepon" name="nomor_telepon" class="input-field"
                                        placeholder="0812-3456-7890" required>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="alamat_lengkap" class="block text-gray-700 mb-2 font-medium">Alamat
                                        Lengkap</label>
                                    <input type="text" id="alamat_lengkap" name="alamat_lengkap" class="input-field"
                                        placeholder="Alamat lengkap rumah (misal: Jl. Sudirman No. 12)" required>
                                    
                                    <!-- Google Maps Iframe -->
                                    <div class="map-container">
                                        <iframe 
                                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d16938.21773201093!2d110.22159988600852!3d-7.482523574717663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sid!2sid!4v1764593511194!5m2!1sid!2sid" 
                                            width="600" 
                                            height="450" 
                                            style="border:0;" 
                                            allowfullscreen="" 
                                            loading="lazy" 
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                    
                                    <p class="text-sm text-gray-500 mt-2">
                                        <i class="fas fa-info-circle mr-1"></i> Peta menunjukkan lokasi umum di area Magelang
                                    </p>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="catatan_tambahan" class="block text-gray-700 mb-2 font-medium">Catatan
                                        Tambahan</label>
                                    <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3" class="input-field"
                                        placeholder="Catatan khusus untuk tim pembersih"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Jadwal -->
                        <div class="hidden" id="step3">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pilih Jadwal</h2>

                            <!-- Calendar -->
                            <div class="mb-8">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-medium text-gray-800">Pilih Tanggal</h3>
                                    <div class="flex items-center space-x-2">
                                        <button type="button" class="p-2 rounded-full hover:bg-gray-100"
                                            id="prevMonthBtn">
                                            <i class="fas fa-chevron-left text-gray-600"></i>
                                        </button>
                                        <span class="font-medium" id="currentMonthYear">Juli 2023</span>
                                        <button type="button" class="p-2 rounded-full hover:bg-gray-100"
                                            id="nextMonthBtn">
                                            <i class="fas fa-chevron-right text-gray-600"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-7 gap-1 mb-2">
                                    <div class="text-center text-gray-500 text-sm">Min</div>
                                    <div class="text-center text-gray-500 text-sm">Sen</div>
                                    <div class="text-center text-gray-500 text-sm">Sel</div>
                                    <div class="text-center text-gray-500 text-sm">Rab</div>
                                    <div class="text-center text-gray-500 text-sm">Kam</div>
                                    <div class="text-center text-gray-500 text-sm">Jum</div>
                                    <div class="text-center text-gray-500 text-sm">Sab</div>
                                </div>
                                <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>
                                <input type="hidden" id="selectedDate" name="selected_date" required>
                            </div>

                            <!-- Custom Time Input -->
                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-800 mb-4">Pilih Waktu Layanan (Durasi: 2 Jam)</h3>
                                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                                    <p class="text-blue-800 text-sm mb-3">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Jam operasional: 08.00 – 18.00 WIB. 
                                    </p>
                                    
                                    <div class="time-input-container">
                                        <!-- Start Time -->
                                        <div class="time-input-wrapper">
                                            <input type="text" id="startTime" name="start_time" class="time-input"
                                                value="08:00" readonly placeholder="Pilih jam">
                                            <div id="startTimeDropdown" class="time-dropdown">
                                                <!-- Options akan diisi oleh JavaScript -->
                                            </div>
                                        </div>
                                        
                                        <span class="time-separator">-</span>
                                        
                                        <!-- End Time -->
                                        <div class="time-input-wrapper">
                                            <input type="text" id="endTime" name="end_time" class="time-input" 
                                                value="10:00" readonly placeholder="Auto">
                                        </div>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mt-2">
                                        Durasi: <span id="durationDisplay" class="font-semibold">2 jam</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Pembayaran -->
                        <div class="hidden" id="step4">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Metode Pembayaran</h2>

                            <div class="mb-6">
                                <div id="paymentMethods" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    <!-- QRIS -->
                                    <div data-method="QRIS" class="payment-method-card">
                                        <div class="flex flex-col items-center">
                                            <img src="{{ asset('images/payments/qris.png') }}" alt="QRIS"
                                                class="h-12 w-auto mb-2 object-contain">
                                            <span class="font-semibold text-gray-700">QRIS</span>
                                        </div>
                                    </div>

                                    <!-- OVO -->
                                    <div data-method="OVO" class="payment-method-card">
                                        <div class="flex flex-col items-center">
                                            <img src="{{ asset('images/payments/ovo.png') }}" alt="OVO"
                                                class="h-12 w-auto mb-2 object-contain">
                                            <span class="font-semibold text-gray-700">OVO</span>
                                        </div>
                                    </div>

                                    <!-- GoPay -->
                                    <div data-method="GoPay" class="payment-method-card">
                                        <div class="flex flex-col items-center">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/1200px-Gopay_logo.svg.png"
                                                alt="GoPay" class="h-12 w-auto mb-2 object-contain">
                                            <span class="font-semibold text-gray-700">GoPay</span>
                                        </div>
                                    </div>

                                    <!-- DANA -->
                                    <div data-method="DANA" class="payment-method-card">
                                        <div class="flex flex-col items-center">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/1200px-Logo_dana_blue.svg.png"
                                                alt="DANA" class="h-12 w-auto mb-2 object-contain">
                                            <span class="font-semibold text-gray-700">DANA</span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="selectedPaymentMethod" name="selected_payment_method" required>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="bg-blue-50 p-4 rounded-lg mb-6">
                                <div class="flex items-start">
                                    <input type="checkbox" id="terms" name="terms" class="mt-1 mr-3" required>
                                    <label for="terms" class="text-sm text-gray-700">
                                        Saya menyetujui <a href="#" class="text-blue-600 hover:underline">Syarat dan
                                            Ketentuan</a>
                                        serta <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a>
                                        PureSpace
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between pt-6 border-t border-gray-200">
                            <button type="button" id="prevStepButton"
                                class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 hidden">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali
                            </button>
                            <button type="button" id="nextStepButton"
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                                Lanjutkan <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                            <button type="submit" id="submitButton"
                                class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium flex items-center justify-center hidden">
                                <span id="submitButtonText"><i class="fas fa-dollar-sign mr-2"></i> Bayar
                                    Sekarang</span>
                                <i id="submitButtonSpinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Right Side - Order Summary -->
            <div class="w-full lg:w-1/3">
                <div class="booking-card bg-white p-6 sticky top-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>

                    <!-- Service Summary -->
                    <div class="border-b border-gray-200 pb-4 mb-4">
                        <div class="flex items-start mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-home text-blue-600 text-xl" id="summaryServiceIcon"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-800" id="summaryServiceName">Pilih Layanan</h3>
                                <p class="text-sm text-gray-600" id="summaryServiceDesc">Pilih layanan yang diinginkan
                                </p>
                            </div>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Durasi</span>
                            <span id="summaryDuration">-</span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal</span>
                            <span class="font-medium" id="summaryDate">Belum dipilih</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Waktu</span>
                            <span class="font-medium" id="summaryTime">Belum dipilih</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Alamat</span>
                            <span class="font-medium text-right max-w-[200px]" id="summaryAddress">Belum diisi</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                            <span class="text-gray-600">Status Pembayaran</span>
                            <span class="font-bold text-red-600" id="paymentStatusText">Belum Dibayar</span>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-800" id="summarySubtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diskon</span>
                            <span class="text-green-600" id="summaryDiscount">-Rp 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg pt-3 border-t border-gray-200">
                            <span>Total</span>
                            <span id="summaryTotal">Rp 0</span>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-6">
                        <div class="flex mb-2">
                            <input type="text" id="promoCode"
                                class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none"
                                placeholder="Kode promo">
                            <button type="button" id="applyPromoBtn"
                                class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-2xl font-bold text-blue-600 flex items-center mb-4">
                        PureSpace
                    </div>
                    <p class="text-gray-400 mb-4">Memberikan layanan pembersihan rumah profesional dengan standar tinggi
                        dan harga terjangkau.</p>
                    <div class="flex space-x-4">
                        <a href="https://facebook.com/purespace" target="_blank"
                            class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/purespace" target="_blank"
                            class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com/purespace" target="_blank"
                            class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="#services" class="text-gray-400 hover:text-white">Pembersihan Rutin</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Pembersihan Mendalam</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Pembersihan Perabot & Furnitur</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Lainya</h4>
                    <ul class="space-y-2">
                        <li><a href="#about" class="text-gray-400 hover:text-white">Tentang Kami</a></li>
                        <li><a href="/careers" class="text-gray-400 hover:text-white">Syarat dan ketentuan</a></li>
                        <li><a href="/privacy-policy" class="text-gray-400 hover:text-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2">
                        <li class="flex items-start text-gray-400"><i class="fas fa-map-marker-alt mt-1 mr-2"></i>
                            Magelang, Indonesia</li>
                        <li class="flex items-center text-gray-400"><i class="fas fa-phone-alt mr-2"></i> +6285710045896
                        </li>
                        <li class="flex items-center text-gray-400"><i class="fas fa-envelope mr-2"></i>
                            PureSpace@gmail.com</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2025 PureSpace. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Success/Error Modal -->
    <div id="bookingModal" class="modal-overlay">
        <div class="modal-content">
            <i id="modalIcon" class="text-5xl mb-4"></i>
            <h3 id="modalTitle" class="text-2xl font-bold mb-3"></h3>
            <p id="modalMessage" class="text-gray-600 mb-6"></p>
            <button id="closeModalBtn"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">Tutup</button>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.querySelector('.mobile-menu-button');
        const mobileMenu = document.querySelector('.mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });
        }

        // Service data
        const serviceData = {
            'regular': {
                name: 'Pembersihan Rutin',
                description: 'Paket Standar',
                icon: 'fa-home',
                iconColor: 'text-blue-600',
                duration: '2 jam',
                price: 100000,
                discount: 0
            },
            'deep': {
                name: 'Pembersihan Mendalam',
                description: 'Paket Intensif',
                icon: 'fa-broom',
                iconColor: 'text-green-600',
                duration: '2 jam',
                price: 200000,
                discount: 0
            },
            'furniture': {
                name: 'Pembersihan Perabot & Furnitur',
                description: 'Paket Spesialis',
                icon: 'fa-couch',
                iconColor: 'text-purple-600',
                duration: '2 jam',
                price: 250000,
                discount: 0
            },
            'premium': {
                name: 'Paket Premium',
                description: 'Paket Lengkap',
                icon: 'fa-crown',
                iconColor: 'text-orange-600',
                duration: '2 jam',
                price: 400000,
                discount: 0
            }
        };

        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 4;
        let selectedService = null;

        // Step navigation elements
        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const step3 = document.getElementById('step3');
        const step4 = document.getElementById('step4');
        const prevStepButton = document.getElementById('prevStepButton');
        const nextStepButton = document.getElementById('nextStepButton');
        const submitButton = document.getElementById('submitButton');

        // Service selection
        const serviceOptions = document.querySelectorAll('.service-option');
        const selectedServiceInput = document.getElementById('selectedService');

        serviceOptions.forEach(option => {
            option.addEventListener('click', () => {
                serviceOptions.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');
                selectedService = option.dataset.service;
                selectedServiceInput.value = selectedService;

                updateOrderSummary();
            });
        });

        // Update order summary
        function updateOrderSummary() {
            if (selectedService && serviceData[selectedService]) {
                const service = serviceData[selectedService];
                document.getElementById('summaryServiceName').textContent = service.name;
                document.getElementById('summaryServiceDesc').textContent = service.description;
                document.getElementById('summaryServiceIcon').className = `fas ${service.icon} ${service.iconColor} text-xl`;
                document.getElementById('summaryDuration').textContent = service.duration;
                document.getElementById('summarySubtotal').textContent = `Rp ${service.price.toLocaleString('id-ID')}`;
                document.getElementById('summaryDiscount').textContent = `-Rp ${service.discount.toLocaleString('id-ID')}`;
                document.getElementById('summaryTotal').textContent = `Rp ${(service.price - service.discount).toLocaleString('id-ID')}`;
            }
        }

        // Step navigation
        function showStep(step) {
            step1.classList.add('hidden');
            step2.classList.add('hidden');
            step3.classList.add('hidden');
            step4.classList.add('hidden');

            document.getElementById(`step${step}`).classList.remove('hidden');
            updateStepIndicators(step);
            updateNavigationButtons(step);
        }

        function updateStepIndicators(step) {
            for (let i = 1; i <= totalSteps; i++) {
                const indicator = document.getElementById(`stepIndicator${i}`);
                indicator.classList.remove('active', 'completed');
                indicator.innerHTML = `<span>${i}</span>`;
            }

            for (let i = 1; i < step; i++) {
                const indicator = document.getElementById(`stepIndicator${i}`);
                indicator.classList.add('completed');
                indicator.innerHTML = '<i class="fas fa-check"></i>';
            }

            document.getElementById(`stepIndicator${step}`).classList.add('active');
            updateProgressLine();
        }

        function updateNavigationButtons(step) {
            if (step === 1) {
                prevStepButton.classList.add('hidden');
                nextStepButton.classList.remove('hidden');
                submitButton.classList.add('hidden');
                nextStepButton.textContent = 'Lanjutkan';
            } else if (step === totalSteps) {
                prevStepButton.classList.remove('hidden');
                nextStepButton.classList.add('hidden');
                submitButton.classList.remove('hidden');
            } else {
                prevStepButton.classList.remove('hidden');
                nextStepButton.classList.remove('hidden');
                submitButton.classList.add('hidden');
                nextStepButton.textContent = 'Lanjutkan';
            }
        }

        function updateProgressLine() {
            const progressFill = document.getElementById('progressFill');
            const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressFill.style.width = `${progressWidth}%`;
        }

        // Navigation button events
        nextStepButton.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    currentStep++;
                    showStep(currentStep);
                }
            }
        });

        prevStepButton.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });

        // Step validation
        function validateStep(step) {
            switch (step) {
                case 1:
                    if (!selectedService) {
                        showModal('error', 'Peringatan!', 'Harap pilih layanan terlebih dahulu.');
                        return false;
                    }
                    return true;
                case 2:
                    const requiredFields = ['nama_lengkap', 'email', 'nomor_telepon', 'alamat_lengkap'];
                    for (const field of requiredFields) {
                        const input = document.getElementById(field);
                        if (!input.value.trim()) {
                            showModal('error', 'Peringatan!', `Harap isi field ${input.previousElementSibling.textContent}`);
                            input.focus();
                            return false;
                        }
                    }
                    return true;
                case 3:
                    return validateStep3();
                case 4:
                    if (!document.getElementById('selectedPaymentMethod').value) {
                        showModal('error', 'Peringatan!', 'Harap pilih metode pembayaran terlebih dahulu.');
                        return false;
                    }
                    if (!document.getElementById('terms').checked) {
                        showModal('error', 'Peringatan!', 'Harap setujui syarat dan ketentuan.');
                        return false;
                    }
                    return true;
                default:
                    return true;
            }
        }

        // Calendar functionality
        const calendarGrid = document.getElementById('calendarGrid');
        const currentMonthYear = document.getElementById('currentMonthYear');
        const prevMonthBtn = document.getElementById('prevMonthBtn');
        const nextMonthBtn = document.getElementById('nextMonthBtn');
        const selectedDateInput = document.getElementById('selectedDate');
        const summaryDate = document.getElementById('summaryDate');

        let currentDate = new Date();
        let selectedCalendarDate = null;

        function renderCalendar() {
            calendarGrid.innerHTML = '';
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            currentMonthYear.textContent = new Date(year, month).toLocaleString('id-ID', { month: 'long', year: 'numeric' });

            const firstDayOfMonth = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < firstDayOfMonth; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.classList.add('calendar-day', 'text-gray-300');
                calendarGrid.appendChild(emptyDay);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dayCell = document.createElement('div');
                dayCell.classList.add('calendar-day');
                dayCell.textContent = day;
                dayCell.dataset.date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

                const fullDate = new Date(year, month, day);
                fullDate.setHours(0, 0, 0, 0);
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                if (fullDate < today) {
                    dayCell.classList.add('text-gray-300', 'cursor-not-allowed');
                } else {
                    dayCell.addEventListener('click', () => {
                        document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('selected'));
                        dayCell.classList.add('selected');
                        selectedCalendarDate = fullDate;
                        selectedDateInput.value = dayCell.dataset.date;
                        summaryDate.textContent = fullDate.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                    });

                    if (!selectedCalendarDate && fullDate.toDateString() === today.toDateString()) {
                        dayCell.classList.add('selected');
                        selectedCalendarDate = fullDate;
                        selectedDateInput.value = dayCell.dataset.date;
                        summaryDate.textContent = fullDate.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                    }
                }
                calendarGrid.appendChild(dayCell);
            }
        }

        prevMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            selectedCalendarDate = null;
            renderCalendar();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            selectedCalendarDate = null;
            renderCalendar();
        });

        // Time input functionality dengan custom dropdown
        const startTimeInput = document.getElementById('startTime');
        const endTimeInput = document.getElementById('endTime');
        const startTimeDropdown = document.getElementById('startTimeDropdown');
        const durationDisplay = document.getElementById('durationDisplay');
        const summaryTime = document.getElementById('summaryTime');

        // Generate waktu dari 08:00 sampai 16:00 (karena durasi 2 jam, max start jam 16:00)
        function generateTimeOptions() {
            const options = [];
            for (let hour = 8; hour <= 17; hour++) { 
                const timeString = `${String(hour).padStart(2, '0')}:00`;
                options.push(timeString);
            }
            return options;
        }

        // Populate dropdown dengan options
        function populateTimeDropdown() {
            const timeOptions = generateTimeOptions();
            startTimeDropdown.innerHTML = '';
            
            timeOptions.forEach(time => {
                const option = document.createElement('div');
                option.className = 'time-option';
                option.textContent = time;
                option.dataset.time = time;
                option.addEventListener('click', () => {
                    startTimeInput.value = time;
                    startTimeDropdown.classList.remove('show');
                    calculateEndTime();
                });
                startTimeDropdown.appendChild(option);
            });
        }

        // Toggle dropdown
        startTimeInput.addEventListener('click', (e) => {
            e.stopPropagation();
            startTimeDropdown.classList.toggle('show');
        });

        // Close dropdown ketika klik di luar
        document.addEventListener('click', (e) => {
            if (!startTimeInput.contains(e.target) && !startTimeDropdown.contains(e.target)) {
                startTimeDropdown.classList.remove('show');
            }
        });

        // Calculate end time
        function calculateEndTime() {
            const startTime = startTimeInput.value;
            
            if (startTime) {
                const [startHours] = startTime.split(':').map(Number);
                
                // Hitung waktu selesai (start time + 2 jam)
                let endHours = startHours + 2;
                
                // Format end time
                const endTimeString = `${String(endHours).padStart(2, '0')}:00`;
                endTimeInput.value = endTimeString;
                
                // Update display
                durationDisplay.textContent = '2 jam';
                if (summaryTime) {
                    summaryTime.textContent = `${startTime} - ${endTimeString}`;
                }
            }
        }

        // Step 3 validation
        function validateStep3() {
            if (!document.getElementById('selectedDate').value) {
                showModal('error', 'Peringatan!', 'Harap pilih tanggal terlebih dahulu.');
                return false;
            }
            
            const startTime = document.getElementById('startTime').value;
            const endTime = document.getElementById('endTime').value;
            
            if (!startTime || !endTime) {
                showModal('error', 'Peringatan!', 'Harap pilih waktu mulai.');
                return false;
            }
            
            return true;
        }

        // Initialize time dropdown
        populateTimeDropdown();
        calculateEndTime();

        // Payment method selection
        const paymentMethods = document.querySelectorAll('.payment-method-card');
        const selectedPaymentMethodInput = document.getElementById('selectedPaymentMethod');

        paymentMethods.forEach(method => {
            method.addEventListener('click', () => {
                paymentMethods.forEach(m => m.classList.remove('selected-payment'));
                method.classList.add('selected-payment');
                selectedPaymentMethodInput.value = method.dataset.method;
            });
        });

        // Select the first payment method by default
        if (paymentMethods.length > 0) {
            paymentMethods[0].click();
        }

        // Update summary address dynamically
        const alamatLengkapInput = document.getElementById('alamat_lengkap');
        const summaryAddress = document.getElementById('summaryAddress');

        alamatLengkapInput.addEventListener('input', () => {
            summaryAddress.textContent = alamatLengkapInput.value || 'Alamat belum diisi';
        });

        // Promo code functionality
        const promoCodeInput = document.getElementById('promoCode');
        const applyPromoBtn = document.getElementById('applyPromoBtn');

        applyPromoBtn.addEventListener('click', () => {
            const promoCode = promoCodeInput.value.trim();
            if (promoCode) {
                if (promoCode.toUpperCase() === 'DISKON10') {
                    if (selectedService) {
                        const service = serviceData[selectedService];
                        const discount = Math.floor(service.price * 0.1);
                        document.getElementById('summaryDiscount').textContent = `-Rp ${discount.toLocaleString('id-ID')}`;
                        document.getElementById('summaryTotal').textContent = `Rp ${(service.price - service.discount - discount).toLocaleString('id-ID')}`;
                        showModal('success', 'Berhasil!', 'Kode promo berhasil diterapkan! Anda mendapatkan diskon 10%.');
                    }
                } else {
                    showModal('error', 'Gagal!', 'Kode promo tidak valid atau sudah kedaluwarsa.');
                }
            } else {
                showModal('error', 'Peringatan!', 'Harap masukkan kode promo.');
            }
        });

        // Dropdown menu toggle
        const userMenuButtonDesktop = document.getElementById('userMenuButtonDesktop');
        const userDropdownDesktop = document.getElementById('userDropdownDesktop');
        const userMenuButtonMobile = document.getElementById('userMenuButtonMobile');
        const userDropdownMobile = document.getElementById('userDropdownMobile');

        function toggleDropdown(button, dropdown) {
            if (button && dropdown) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();
                    dropdown.classList.toggle('show');
                });
            }
        }

        toggleDropdown(userMenuButtonDesktop, userDropdownDesktop);
        toggleDropdown(userMenuButtonMobile, userDropdownMobile);

        window.addEventListener('click', function (event) {
            if (userDropdownDesktop && userDropdownDesktop.classList.contains('show') && !event.target.matches('#userMenuButtonDesktop') && !event.target.closest('#userDropdownDesktop')) {
                userDropdownDesktop.classList.remove('show');
            }
            if (userDropdownMobile && userDropdownMobile.classList.contains('show') && !event.target.matches('#userMenuButtonMobile') && !event.target.closest('#userDropdownMobile')) {
                userDropdownMobile.classList.remove('show');
            }
        });

        // Modal functions
        const bookingModal = document.getElementById('bookingModal');
        const modalIcon = document.getElementById('modalIcon');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const closeModalBtn = document.getElementById('closeModalBtn');

        function showModal(type, title, message) {
            modalTitle.innerHTML = title;
            modalMessage.innerHTML = message;
            modalIcon.className = '';

            if (type === 'success') {
                modalIcon.classList.add('fas', 'fa-check-circle', 'text-green-500');
            } else if (type === 'error') {
                modalIcon.classList.add('fas', 'fa-times-circle', 'text-red-500');
            } else {
                modalIcon.classList.add('fas', 'fa-info-circle', 'text-blue-500');
            }

            bookingModal.classList.add('show-modal');
        }

        closeModalBtn.addEventListener('click', () => {
            bookingModal.classList.remove('show-modal');
        });

        bookingModal.addEventListener('click', (e) => {
            if (e.target === bookingModal) {
                bookingModal.classList.remove('show-modal');
            }
        });

        // Form submission - AJAX
        const bookingForm = document.getElementById('bookingForm');
        const submitButtonText = document.getElementById('submitButtonText');
        const submitButtonSpinner = document.getElementById('submitButtonSpinner');
        const paymentStatusText = document.getElementById('paymentStatusText');

        if (bookingForm) {
            bookingForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                if (!validateStep(currentStep)) {
                    return;
                }

                // Show loading state
                submitButtonText.classList.add('hidden');
                submitButtonSpinner.classList.remove('hidden');
                submitButton.disabled = true;
                submitButton.classList.add('cursor-not-allowed', 'opacity-75');

                paymentStatusText.textContent = 'Memproses...';
                paymentStatusText.classList.remove('text-red-600', 'text-green-600');
                paymentStatusText.classList.add('text-blue-600');

                try {
                    // Prepare form data
                    const formData = new FormData(bookingForm);
                    
                    // Send AJAX request to server
                    const response = await fetch('{{ route("booking.store") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        // Success - show success modal
                        showModal('success', 'Booking Berhasil!', 
                            'Pesanan Anda telah berhasil dibuat!<br><br>' +
                            '<strong>Kode Booking:</strong> ' + result.booking_reference + '<br><br>' +
                            'Terima kasih telah menggunakan layanan PureSpace!'
                        );
                        
                        paymentStatusText.textContent = 'Sudah Dibayar';
                        paymentStatusText.classList.remove('text-blue-600', 'text-red-600');
                        paymentStatusText.classList.add('text-green-600');
                        
                    } else {
                        // Error from server
                        throw new Error(result.message || 'Terjadi kesalahan saat memproses booking');
                    }

                } catch (error) {
                    console.error('Booking Error:', error);
                    
                    // Show error modal
                    showModal('error', 'Booking Gagal!', error.message || 'Terjadi kesalahan saat memproses booking. Silakan coba lagi.');
                    
                    paymentStatusText.textContent = 'Gagal';
                    paymentStatusText.classList.remove('text-blue-600', 'text-green-600');
                    paymentStatusText.classList.add('text-red-600');
                    
                } finally {
                    // Reset button state
                    submitButtonText.classList.remove('hidden');
                    submitButtonSpinner.classList.add('hidden');
                    submitButton.disabled = false;
                    submitButton.classList.remove('cursor-not-allowed', 'opacity-75');
                }
            });
        }

        // Initialize first step
        showStep(1);
        updateProgressLine();
        renderCalendar();
    </script>
</body>

</html>