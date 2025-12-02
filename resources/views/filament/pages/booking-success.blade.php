<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - PureSpace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-green-500 text-4xl"></i>
        </div>

        <!-- Success Message -->
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Booking Berhasil!</h1>
        <p class="text-gray-600 mb-2">Pesanan Anda telah berhasil dibuat.</p>
        <p class="text-gray-600 mb-6">Terima kasih telah menggunakan layanan PureSpace.</p>

        <!-- Booking Details -->
        @if(isset($booking))
        <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
            <h3 class="font-semibold text-gray-800 mb-3">Detail Booking:</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Kode Booking:</span>
                    <span class="font-semibold">{{ $booking->booking_reference }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Layanan:</span>
                    <span class="font-semibold">{{ $booking->service->name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tanggal:</span>
                    <span class="font-semibold">{{ $booking->tanggal_booking }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Waktu:</span>
                    <span class="font-semibold">{{ $booking->waktu_booking }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total:</span>
                    <span class="font-semibold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="space-y-3">
            <a href="{{ route('home') }}" 
               class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold block">
                <i class="fas fa-home mr-2"></i>Kembali ke Beranda
            </a>
            <a href="http://localhost:8000/admin/bookings" 
               class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition duration-200 font-semibold block">
                <i class="fas fa-list mr-2"></i>Lihat di Admin
            </a>
        </div>

        <!-- Info -->
        <p class="text-xs text-gray-500 mt-6">
            Data booking telah tersimpan di sistem dan dapat dilihat di dashboard admin.
        </p>
    </div>

    <script>
        // Redirect ke admin setelah 5 detik (opsional)
        setTimeout(() => {
            window.location.href = 'http://localhost:8000/admin/bookings';
        }, 5000);
    </script>
</body>
</html>