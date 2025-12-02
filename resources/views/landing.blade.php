<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PureSpace - Layanan Pembersihan Rumah Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6', // Biru utama
                        secondary: '#1d4ed8', // Biru gelap
                        dark: '#1e293b',
                        light: '#f8fafc',
                        orange: { // Palet orange untuk CTA buttons
                            500: '#f97316',
                            600: '#ea580c'
                        },
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'float': 'float 3s ease-in-out infinite'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(20px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        }
                    },
                    fontFamily: { // Menambahkan Poppins ke konfigurasi Tailwind
                        'poppins': ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
            background-color: #f9fafb;
            /* Keep light background for general body */
        }

        /* Enhanced Hero Section */
        .hero-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
        }

        .hero-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Enhanced Card Hover Effects */
        .service-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #e2e8f0;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border-color: #3b82f6;
        }

        /* Glass Morphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Floating Animation */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Enhanced Button Styles */
        .btn-glow {
            position: relative;
            overflow: hidden;
        }

        .btn-glow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-glow:hover::before {
            left: 100%;
        }

        /* Testimonial Carousel */
        .testimonial-carousel {
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
        }

        .testimonial-slide {
            scroll-snap-align: start;
            flex: 0 0 auto;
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

        /* btn-primary will remain blue for login/contact us buttons */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.5);
        }

        /* Styles for orange CTA buttons */
        .btn-cta-orange {
            background-color: #f97316;
            /* orange-500 */
            transition: all 0.3s ease;
        }

        .btn-cta-orange:hover {
            background-color: #ea580c;
            /* orange-600 */
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.5);
        }

        .btn-outline {
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background-color: #3b82f6;
            color: white;
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .faq-content.open {
            max-height: 500px;
            transition: max-height 0.5s ease-in;
        }

        .rotate-180 {
            transform: rotate(180deg);
        }

        /* Dropdown specific styles (from booking/create.blade.php) */
        .dropdown-container {
            position: relative;
            /* Container untuk tombol dan dropdown */
            display: inline-block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            /* Di bawah elemen parent (tombol) */
            right: 0;
            /* Sejajar dengan sisi kanan tombol */
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            /* Higher z-index to ensure it's on top */
            border-radius: 0.5rem;
            overflow: hidden;
            margin-top: 0.5rem;
            /* Memberi sedikit jarak dari tombol */
        }

        .dropdown-menu a,
        .dropdown-menu button {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
            width: 100%;
            /* Ensure button takes full width */
            border: none;
            /* Remove button default border */
            background: none;
            /* Remove button default background */
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu.show {
            display: block;
        }

        /* User button styling to match the image (from booking/create.blade.php) */
        .user-dropdown-button {
            background-color: #3B82F6;
            /* Primary blue */
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            /* Rounded corners */
            font-weight: 600;
            /* Semi-bold */
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
            border: none;
            /* Remove default button border */
        }

        .user-dropdown-button:hover {
            background-color: #2563eb;
            /* Darker blue on hover */
        }

        /* New improvements */
        .section-padding {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .testimonial-card {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.15);
            border-color: #3b82f6;
        }

        .contact-input {
            transition: all 0.3s ease;
        }

        .contact-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .footer-link {
            transition: all 0.2s ease;
        }

        .footer-link:hover {
            padding-left: 5px;
        }

        .service-icon {
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1);
            background-color: #3b82f6;
        }

        .service-card:hover .service-icon i {
            color: white;
        }
    </style>
</head>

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
                <a href="{{ route('home') }}" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Beranda</a>
                <a href="{{ route('home') }}#services"
                    class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Layanan</a>
                <a href="{{ route('home') }}#about" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2">Tentang
                    Kami</a>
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
                <li><a href="{{ route('home') }}#about" class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Tentang
                        Kami</a></li>
                <li><a href="{{ route('home') }}#testimonials"
                        class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Testimoni</a></li>
                <li><a href="{{ route('home') }}#contact"
                        class="block px-4 py-3 text-gray-700 hover:bg-blue-50">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<section id="home" class="hero-section pt-24 pb-16 md:pt-28 md:pb-20 hero-gradient text-white relative overflow-hidden">
    <div class="absolute inset-0 hero-pattern opacity-10"></div>
    <div class="container mx-auto px-4 sm:px-6 relative z-10">
        <div class="flex flex-col md:flex-row items-center justify-between md:gap-12">
            <div class="md:w-1/2 mb-10 md:mb-0 text-center md:text-left animate-on-scroll">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight mt-8 md:mt-12">
                    Pembersih Rumah Profesional Pilihan Keluarga
                </h1>
                <p class="text-lg md:text-xl mb-8 opacity-90 max-w-lg">
                    Jasa kebersihan rumah, kantor & berbagai layanan kebersihan lainnya
                    dengan tenaga profesional.
                </p>
                <div
                    class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 justify-center md:justify-start">
                    {{-- Tombol "Pesan Sekarang" di Hero Section, menggunakan warna orange --}}
                    <a href="{{ route('booking.create') }}"
                        class="btn-cta-orange text-white px-8 py-3 rounded-lg font-semibold text-center inline-block btn-glow">
                        Pesan Sekarang
                    </a>
                    <a href="#services" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold text-center
                           hover:bg-white hover:text-primary transition-all duration-300">
                        Lihat Layanan
                    </a>
                </div>
                {{-- Bagian "Terpercaya, Berkualitas, Cepat, Fleksibel, Professional" ditambahkan kembali --}}
                <div class="mt-12 grid grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-4">
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-handshake text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Terpercaya</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-award text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Berkualitas</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-tachometer-alt text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Cepat</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-sync-alt text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Fleksibel</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-user-tie text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Profesional</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-leaf text-white text-2xl mr-3"></i>
                        <span class="text-white font-medium">Ramah Lingkungan</span>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center animate-on-scroll">
                {{-- Gambar Hero Baru dari Pexels --}}
                <div class="relative">
                    <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2"
                        alt="Interior Design of a House"
                        class="rounded-3xl shadow-2xl w-full max-w-lg floating object-contain h-auto">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            {{-- Dipertahankan seperti sebelumnya, namun bisa disesuaikan jika ada ikon atau data spesifik --}}
            <div class="p-6 bg-blue-50 rounded-xl stat-card animate-on-scroll">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">20+</div>
                <div class="text-gray-600 text-sm md:text-base">Rumah Dibersihkan</div>
            </div>
            <div class="p-6 bg-blue-50 rounded-xl stat-card animate-on-scroll">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">95%</div>
                <div class="text-gray-600 text-sm md:text-base">Kepuasan Pelanggan</div>
            </div>
            <div class="p-6 bg-blue-50 rounded-xl stat-card animate-on-scroll">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">5+</div>
                <div class="text-gray-600 text-sm md:text-base">Staff Profesional</div>
            </div>
            <div class="p-6 bg-blue-50 rounded-xl stat-card animate-on-scroll">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">
                    < 30 Menit</div>
                        <div class="text-gray-600 text-sm md:text-base">Waktu Respon Cepat</div>
                </div>
            </div>
        </div>
</section>

<section id="services" class="section-padding bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Layanan Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Kami menawarkan berbagai layanan pembersihan rumah yang disesuaikan dengan kebutuhan Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Pembersihan Rutin -->
            <div class="service-card bg-white p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 service-icon">
                    <i class="fas fa-home text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Pembersihan Rutin</h3>
                <p class="text-gray-600 mb-4">
                    Layanan pembersihan rutin untuk menjaga rumah Anda selalu bersih dan nyaman.
                </p>
                <ul class="mb-6 text-gray-600">
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Menyapu dan
                        mengepel lantai</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Membersihkan
                        debu
                        di seluruh ruangan</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Membersihkan
                        kamar
                        mandi dan dapur</li>
                </ul>
                <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 100.000/sesi</div>
                <button
                    class="mt-4 text-blue-600 hover:text-blue-800 font-semibold flex items-center open-service-modal"
                    data-service="Pembersihan Rutin">
                    Pelajari Lebih Lanjut <i class="fas fa-arrow-right ml-2 text-sm"></i>
                </button>
            </div>

            <!-- Pembersihan Mendalam -->
            <div class="service-card bg-white p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 service-icon">
                    <i class="fas fa-broom text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Pembersihan Mendalam</h3>
                <p class="text-gray-600 mb-4">
                    Pembersihan menyeluruh untuk semua sudut rumah Anda, termasuk area yang sering terlewatkan.
                </p>
                <ul class="mb-6 text-gray-600">
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Membersihkan
                        bawah
                        furnitur</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Membersihkan
                        jendela dan bingkai</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Membersihkan
                        lemari
                        dan laci</li>
                </ul>
                <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 200.000/sesi</div>
                <button
                    class="mt-4 text-blue-600 hover:text-blue-800 font-semibold flex items-center open-service-modal"
                    data-service="Pembersihan Mendalam">
                    Pelajari Lebih Lanjut <i class="fas fa-arrow-right ml-2 text-sm"></i>
                </button>
            </div>

            <!-- Pembersihan Perabot & Furnitur -->
            <div class="service-card bg-white p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 service-icon">
                    <i class="fas fa-couch text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Pembersihan Perabot & Furnitur</h3>
                <p class="text-gray-600 mb-4">
                    Layanan khusus untuk membersihkan dan merawat perabot rumah seperti sofa, kasur, dan tirai agar
                    tetap
                    higienis dan terlihat seperti baru.
                </p>
                <ul class="mb-6 text-gray-600">
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Vacuum dan
                        pembersihan sofa serta kursi kain</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Pembersihan
                        kasur dari debu dan tungau</li>
                    <li class="mb-2 flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Disinfeksi
                        area tempat duduk dan pelapis kain</li>
                </ul>
                <div class="text-blue-600 font-semibold text-lg">Mulai dari Rp 250.000/sesi</div>
                <button
                    class="mt-4 text-blue-600 hover:text-blue-800 font-semibold flex items-center open-service-modal"
                    data-service="Pembersihan Perabot & Furnitur">
                    Pelajari Lebih Lanjut <i class="fas fa-arrow-right ml-2 text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</section>


<section id="how-it-works" class="section-padding bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Bagaimana PureSpace Bekerja</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Proses pemesanan dan layanan kami dirancang untuk
                kemudahan
                Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6 bg-blue-50 rounded-xl shadow-md animate-on-scroll">
                <div
                    class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-6 border-4 border-blue-200">
                    <i class="fas fa-calendar-check text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">1. Pilih Layanan & Jadwal</h3>
                <p class="text-gray-600">Pilih jenis layanan yang Anda butuhkan dan tentukan tanggal serta waktu
                    yang sesuai untuk Anda.</p>
            </div>

            <div class="p-6 bg-blue-50 rounded-xl shadow-md animate-on-scroll">
                <div
                    class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-6 border-4 border-blue-200">
                    <i class="fas fa-user-shield text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">2. Tim Profesional Datang</h3>
                <p class="text-gray-600">Tim pembersih terlatih kami akan datang ke lokasi Anda tepat waktu dengan
                    peralatan lengkap.</p>
            </div>

            <div class="p-6 bg-blue-50 rounded-xl shadow-md animate-on-scroll">
                <div
                    class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-6 border-4 border-blue-200">
                    <i class="fas fa-check-circle text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">3. Nikmati Rumah Bersih</h3>
                <p class="text-gray-600">Duduk santai dan biarkan kami melakukan sisanya. Rumah Anda akan bersih
                    sempurna dan nyaman.</p>
            </div>
        </div>
    </div>
</section>

<section id="about" class="section-padding bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0 md:pr-10 animate-on-scroll">
                <div class="relative">
                    <img src="{{ asset('images/logo.jpg') }}" alt="PureSpace Logo"
                        class="rounded-xl shadow-lg w-full object-contain bg-white p-6 border border-gray-200">
                </div>
            </div>
            <div class="md:w-1/2 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Tentang PureSpace</h2>
                <p class="text-gray-600 mb-6 text-lg">PureSpace didirikan dengan misi memberikan layanan
                    pembersihan rumah berkualitas tinggi dengan harga terjangkau. Kami percaya bahwa rumah yang
                    bersih adalah fondasi untuk kehidupan yang lebih sehat dan bahagia.</p>
                <p class="text-gray-600 mb-8 text-lg">Tim kami terdiri dari profesional yang terlatih dan berpengalaman
                    dalam bidang pembersihan rumah. Kami menggunakan peralatan modern dan produk pembersih ramah
                    lingkungan untuk memberikan hasil terbaik bagi pelanggan kami.</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#contact"
                        class="btn-primary text-white px-8 py-3 rounded-lg font-semibold text-center inline-block">Hubungi
                        Kami</a>
                    <a href="#testimonials"
                        class="btn-outline border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg font-semibold text-center">Lihat
                        Testimoni</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="testimonials" class="section-padding bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Apa Kata Pelanggan Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Dengarkan pengalaman nyata dari pelanggan yang telah
                menggunakan layanan PureSpace.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="testimonial-card p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="flex items-center mb-6">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Customer"
                        class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">Sarah Wijaya</h4>
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"Sangat puas dengan layanan PureSpace! Rumah saya yang sebelumnya
                    berantakan sekarang bersih dan rapi. Staffnya profesional dan ramah. Akan menggunakan layanan
                    rutin dari sekarang."</p>
            </div>

            <div class="testimonial-card p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="flex items-center mb-6">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Customer"
                        class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">Budi Santoso</h4>
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"Sebagai seorang single parent yang sibuk bekerja, PureSpace sangat
                    membantu. Mereka membersihkan rumah dengan sangat teliti, bahkan area-area yang biasanya saya
                    lewatkan. Terima kasih PureSpace!"</p>
            </div>

            <div class="testimonial-card p-8 rounded-xl shadow-lg animate-on-scroll">
                <div class="flex items-center mb-6">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Customer"
                        class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-semibold">Dewi Setiawan</h4>
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"Saya memesan layanan pembersihan mendalam sebelum pindah rumah dan
                    hasilnya luar biasa! Semua furnitur bersih seperti baru. Harga juga sangat reasonable untuk
                    kualitas layanan yang diberikan."</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-blue-600 text-white">
    <div class="container mx-auto px-4 sm:px-6 text-center animate-on-scroll">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Merasakan Rumah Bersih yang Nyaman?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Pesan layanan PureSpace sekarang dan nikmati waktu berkualitas
            bersama keluarga tanpa khawatir tentang kebersihan rumah.</p>
        {{-- Tombol "Pesan Sekarang" di CTA Section --}}
        <a href="{{ route('booking.create') }}"
            class="btn-cta-orange text-white px-8 py-4 rounded-lg font-semibold inline-block transform hover:-translate-y-1 btn-glow">Pesan
            Sekarang</a>
    </div>
</section>

<section id="contact" class="section-padding bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Silakan hubungi kami untuk informasi lebih lanjut atau
                untuk
                memesan layanan.</p>
        </div>

        <div class="flex flex-col md:flex-row animate-on-scroll">
            <div class="md:w-1/2 mb-10 md:mb-0 md:pr-10">
                <div class="bg-gray-50 p-8 rounded-xl shadow-lg h-full">
                    <h3 class="text-xl font-semibold mb-6">Informasi Kontak</h3>

                    <div class="flex items-start mb-6">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-map-marker-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Alamat</h4>
                            <p class="text-gray-600">Jl. Urip Sumoharjo Pinggirrejo No.26, Magelang</p>
                        </div>
                    </div>

                    <div class="flex items-start mb-6">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-phone-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Telepon</h4>
                            <p class="text-gray-600">+6285710045896</p>
                        </div>
                    </div>

                    <div class="flex items-start mb-6">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-envelope text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Email</h4>
                            <p class="text-gray-600">PureSpace@gmail.com</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-clock text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Jam Operasional</h4>
                            <p class="text-gray-600">Senin - Minggu: 08.00 - 18.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:w-1/2">
                <div class="bg-gray-50 p-8 rounded-xl shadow-lg h-full">
                    <h3 class="text-xl font-semibold mb-6">Formulir Kontak</h3>
                    <form id="contactForm">
                        <div class="mb-6">
                            <label for="name" class="block text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="name"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 contact-input"
                                required>
                        </div>

                        <div class="mb-6">
                            <label for="email" class="block text-gray-700 mb-2">Email</label>
                            <input type="email" id="email"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 contact-input"
                                required>
                        </div>

                        <div class="mb-6">
                            <label for="phone" class="block text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="tel" id="phone"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 contact-input"
                                required>
                        </div>

                        <div class="mb-6">
                            <label for="service" class="block text-gray-700 mb-2">Layanan yang Diminati</label>
                            <select id="service"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 contact-input">
                                <option value="">Pilih Layanan</option>
                                <option value="regular">Pembersihan Rutin</option>
                                <option value="deep">Pembersihan Mendalam</option>
                                <option value="carpet">Pembersihan Perabot & Furnitur</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-gray-700 mb-2">Pesan</label>
                            <textarea id="message" rows="4"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 contact-input"
                                required></textarea>
                        </div>

                        <button type="submit"
                            class="w-full btn-primary text-white px-6 py-3 rounded-lg font-semibold btn-glow">Kirim
                            Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Temukan jawaban atas pertanyaan umum tentang layanan
                kami.
            </p>
        </div>

        <div class="max-w-3xl mx-auto">
            <div class="mb-6 bg-white p-6 rounded-xl shadow-lg animate-on-scroll">
                <button class="faq-toggle w-full flex justify-between items-center text-left">
                    <h3 class="text-lg font-semibold">Berapa lama waktu yang dibutuhkan untuk pembersihan rutin?
                    </h3>
                    <i class="fas fa-chevron-down text-blue-600 ml-4 transition-transform duration-300"></i>
                </button>
                <div class="faq-content mt-4">
                    <p class="text-gray-600">Waktu pembersihan tergantung pada ukuran rumah dan tingkat kekotoran.
                        Rata-rata, pembersihan rutin membutuhkan waktu 2-4 jam untuk rumah dengan 3 kamar tidur.</p>
                </div>
            </div>

            <div class="mb-6 bg-white p-6 rounded-xl shadow-lg animate-on-scroll">
                <button class="faq-toggle w-full flex justify-between items-center text-left">
                    <h3 class="text-lg font-semibold">Apakah saya perlu menyediakan peralatan pembersih?</h3>
                    <i class="fas fa-chevron-down text-blue-600 ml-4 transition-transform duration-300"></i>
                </button>
                <div class="faq-content mt-4">
                    <p class="text-gray-600">Tidak perlu. Tim kami membawa semua peralatan dan bahan pembersih yang
                        diperlukan. Kami menggunakan produk pembersih berkualitas tinggi yang aman untuk keluarga
                        dan hewan peliharaan.</p>
                </div>
            </div>

            <div class="mb-6 bg-white p-6 rounded-xl shadow-lg animate-on-scroll">
                <button class="faq-toggle w-full flex justify-between items-center text-left">
                    <h3 class="text-lg font-semibold">Bagaimana cara pembayarannya?</h3>
                    <i class="fas fa-chevron-down text-blue-600 ml-4 transition-transform duration-300"></i>
                </button>
                <div class="faq-content mt-4">
                    <p class="text-gray-600">Pembayaran dapat dilakukan melalui transfer bank sebelum layanan atau
                        tunai setelah layanan selesai. Kami juga menerima pembayaran melalui berbagai e-wallet
                        seperti OVO, GoPay, dan Dana.</p>
                </div>
            </div>

            <div class="mb-6 bg-white p-6 rounded-xl shadow-lg animate-on-scroll">
                <button class="faq-toggle w-full flex justify-between items-center text-left">
                    <h3 class="text-lg font-semibold">Apakah ada garansi untuk layanan Anda?</h3>
                    <i class="fas fa-chevron-down text-blue-600 ml-4 transition-transform duration-300"></i>
                </button>
                <div class="faq-content mt-4">
                    <p class="text-gray-600">Ya, kami memberikan garansi kepuasan 24 jam. Jika Anda tidak puas
                        dengan hasil pembersihan dalam waktu 24 jam setelah layanan, kami akan kembali untuk
                        memperbaikinya tanpa biaya tambahan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-gray-800 text-white py-12">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                {{-- Logo PureSpace di Footer --}}
                <div class="text-2xl font-bold text-blue-600 flex items-center mb-4">
                    PureSpace
                </div>
                <p class="text-gray-400 mb-4">Memberikan layanan pembersihan rumah profesional dengan standar tinggi
                    dan harga terjangkau.</p>
                <div class="flex space-x-4">
                    <a href="https://facebook.com/purespace" target="_blank"
                        class="text-gray-400 hover:text-white transition-colors duration-300"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/purespace" target="_blank"
                        class="text-gray-400 hover:text-white transition-colors duration-300"><i
                            class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com/purespace" target="_blank"
                        class="text-gray-400 hover:text-white transition-colors duration-300"><i
                            class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                <ul class="space-y-2">
                    <li><a href="#services" class="text-gray-400 hover:text-white footer-link">Pembersihan Rutin</a>
                    </li>
                    <li><a href="#services" class="text-gray-400 hover:text-white footer-link">Pembersihan Mendalam</a>
                    </li>
                    <li><a href="#services" class="text-gray-400 hover:text-white footer-link">Pembersihan Perabot &
                            Furnitur</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Lainya</h4>
                <ul class="space-y-2">
                    <li><a href="#about" class="text-gray-400 hover:text-white footer-link">Tentang Kami</a></li>
                    <li><a href="/careers" class="text-gray-400 hover:text-white footer-link">Syarat dan ketentuan</a>
                    </li>
                    <li><a href="/privacy-policy" class="text-gray-400 hover:text-white footer-link">Kebijakan
                            Privasi</a></li>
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

<div id="serviceDetailModal"
    class="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-8 relative">
        <button id="closeModal" class="absolute top-4 right-4 text-gray-600 hover:text-gray-800 text-2xl">
            <i class="fas fa-times"></i>
        </button>
        <h3 id="modalServiceTitle" class="text-2xl font-bold text-gray-800 mb-4"></h3>
        <p id="modalServiceDescription" class="text-gray-700 mb-6"></p>
        <div id="modalServiceChecklist" class="mb-6">
            <h4 class="font-semibold text-lg mb-3">Apa yang Termasuk:</h4>
            <ul class="list-disc list-inside text-gray-600">
            </ul>
        </div>
        <div id="modalServicePrice" class="text-blue-600 font-semibold text-xl mb-6"></div>
        <a href="{{ route('booking.create') }}"
            class="btn-cta-orange text-white px-6 py-3 rounded-lg font-semibold inline-block">Pesan Sekarang</a>
    </div>
</div>

<script>
    // Mobile menu toggle
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // Adjust for fixed header
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                mobileMenu.classList.remove('active');
            }
        });
    });

    // FAQ toggle functionality
    document.querySelectorAll('.faq-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('i');

            content.classList.toggle('open');
            icon.classList.toggle('rotate-180');
        });
    });

    // Form submission (tetap menggunakan console.log, ganti dengan AJAX/modal jika perlu)
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Terima kasih! Pesan Anda telah terkirim!'); // User-friendly alert
            console.log('Formulir kontak dikirim!');
            contactForm.reset();
        });
    }

    // Animation on scroll
    function animateOnScroll() {
        const elements = document.querySelectorAll('.animate-on-scroll');
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight * 0.85; // Adjust visibility trigger point

            if (elementPosition < screenPosition) {
                element.classList.add('visible');
            } else { // Optionally remove 'visible' class if element scrolls out of view
                // element.classList.remove('visible');
            }
        });
    }

    window.addEventListener('scroll', animateOnScroll);
    window.addEventListener('load', animateOnScroll); // Trigger on page load

    // Dropdown menu toggle for desktop and mobile
    const userMenuButtonDesktop = document.getElementById('userMenuButtonDesktop');
    const userDropdownDesktop = document.getElementById('userDropdownDesktop');
    const userMenuButtonMobile = document.getElementById('userMenuButtonMobile');
    const userDropdownMobile = document.getElementById('userDropdownMobile');

    function toggleDropdown(button, dropdown) {
        if (button && dropdown) {
            button.addEventListener('click', function (event) {
                event.stopPropagation(); // Mencegah event klik menyebar ke window
                dropdown.classList.toggle('show');
            });
        }
    }

    toggleDropdown(userMenuButtonDesktop, userDropdownDesktop);
    toggleDropdown(userMenuButtonMobile, userDropdownMobile);

    // Close dropdowns if the user clicks outside of them
    window.addEventListener('click', function (event) {
        if (userDropdownDesktop && userDropdownDesktop.classList.contains('show') && !event.target.matches(
            '#userMenuButtonDesktop') && !event.target.closest('#userDropdownDesktop')) {
            userDropdownDesktop.classList.remove('show');
        }
        if (userDropdownMobile && userDropdownMobile.classList.contains('show') && !event.target.matches(
            '#userMenuButtonMobile') && !event.target.closest('#userDropdownMobile')) {
            userDropdownMobile.classList.remove('show');
        }
    });

    // Service Modal Logic
    const serviceDetailModal = document.getElementById('serviceDetailModal');
    const closeModalButton = document.getElementById('closeModal');
    const modalServiceTitle = document.getElementById('modalServiceTitle');
    const modalServiceDescription = document.getElementById('modalServiceDescription');
    const modalServiceChecklist = document.getElementById('modalServiceChecklist').querySelector('ul');
    const modalServicePrice = document.getElementById('modalServicePrice');

    const serviceData = {
        "Pembersihan Rutin": {
            description: "Layanan pembersihan rutin untuk menjaga rumah Anda selalu bersih dan nyaman.",
            checklist: [
                "Menyapu, menyedot debu, dan mengepel lantai",
                "Membersihkan debu permukaan furnitur dan dekorasi",
                "Membersihkan cermin dan permukaan kaca",
                "Membersihkan wastafel, toilet, dan shower di kamar mandi",
                "Membersihkan permukaan dapur (meja, wastafel, kompor)",
                "Mengosongkan tempat sampah",
                "Merapiakan tempat tidur"
            ],
            price: "Mulai dari Rp 100.000/sesi"
        },
        "Pembersihan Mendalam": {
            description: "Pembersihan menyeluruh untuk semua sudut rumah Anda, termasuk area yang sering terlewatkan. Direkomendasikan untuk pembersihan awal atau setelah renovasi.",
            checklist: [
                "Semua item pembersihan rutin",
                "Membersihkan bagian dalam dan luar lemari dapur (kosong)",
                "Membersihkan bagian dalam jendela dan bingkai jendela",
                "Membersihkan kipas langit-langit dan lampu",
                "Membersihkan tirai dan kerai",
                "Pembersihan mendalam area nat di kamar mandi dan dapur",
                "Pembersihan sela-sela furnitur"
            ],
            price: "Mulai dari Rp 200.000/sesi"
        },
        "Pembersihan Perabot & Furnitur": {
            description: "Layanan khusus untuk membersihkan dan merawat perabot rumah seperti sofa, kasur, dan tirai agar tetap higienis dan terlihat seperti baru.",
            checklist: [
                "Vacuum dan pembersihan sofa serta kursi kain",
                "Pembersihan kasur dari debu dan tungau",
                "Disinfeksi area tempat duduk dan pelapis kain",
                "Pencucian tirai atau kain pelapis ringan",
                "Pengharum lembut untuk hasil akhir segar"
            ],
            price: "Mulai dari Rp 250.000/sesi"
        }
    };


    document.querySelectorAll('.open-service-modal').forEach(button => {
        button.addEventListener('click', function () {
            const serviceName = this.dataset.service;
            const data = serviceData[serviceName];

            if (data) {
                modalServiceTitle.textContent = serviceName;
                modalServiceDescription.textContent = data.description;
                modalServicePrice.textContent = data.price;

                modalServiceChecklist.innerHTML = ''; // Clear previous checklist
                data.checklist.forEach(item => {
                    const li = document.createElement('li');
                    li.textContent = item;
                    modalServiceChecklist.appendChild(li);
                });

                serviceDetailModal.classList.remove('hidden');
            }
        });
    });

    closeModalButton.addEventListener('click', () => {
        serviceDetailModal.classList.add('hidden');
    });

    // Close modal when clicking outside
    serviceDetailModal.addEventListener('click', (e) => {
        if (e.target === serviceDetailModal) {
            serviceDetailModal.classList.add('hidden');
        }
    });
</script>
</body>

</html>