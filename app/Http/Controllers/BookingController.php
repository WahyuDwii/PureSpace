<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;

class BookingController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        return view('booking', compact('services'));
    }

    public function store(Request $request)
    {
        Log::info('=== START BOOKING PROCESS ===');
        Log::info('Form Data:', $request->all());

        DB::beginTransaction();
        try {
            // Validasi data
            $validated = $request->validate([
                'service_type' => 'required|string|in:regular,deep,furniture,premium',
                'nama_lengkap' => 'required|string|max:255',
                'email' => 'required|email',
                'nomor_telepon' => 'required|string|max:20',
                'alamat_lengkap' => 'required|string',
                'catatan_tambahan' => 'nullable|string',
                'selected_date' => 'required|date',
                'start_time' => 'required',
                'end_time' => 'required',
                'selected_payment_method' => 'required|string|in:QRIS,OVO,GoPay,DANA',
                'terms' => 'required|accepted'
            ]);

            // Cari service
            $service = $this->findServiceByType($validated['service_type']);
            if (!$service) {
                throw new \Exception('Service tidak ditemukan untuk type: ' . $validated['service_type']);
            }

            // Cari atau buat user
            $user = User::where('email', $validated['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => bcrypt(Str::random(10)),
                    'phone' => $validated['nomor_telepon'],
                    'role' => 'customer',
                ]);
            }

            // Generate booking reference
            $bookingReference = $this->generateBookingReference();

            // Hitung total amount
            $totalAmount = $this->calculateTotalAmount($validated['service_type']);

            // PERBAIKAN: Gunakan HANYA field yang ADA di database
            $bookingData = [
                'booking_reference' => $bookingReference,
                'service_id' => $service->id,
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'catatan_tambahan' => $validated['catatan_tambahan'] ?? null,
                
                // FIELD YANG ADA DI DATABASE
                'tanggal_booking' => $validated['selected_date'],
                'waktu_booking' => $validated['start_time'],
                
                'total_amount' => $totalAmount,
                'payment_method' => $validated['selected_payment_method'],
                'status' => 'pending',
                'payment_status' => 'pending',
            ];

            Log::info('Booking data with CORRECT fields:', $bookingData);

            // CREATE BOOKING
            $booking = Booking::create($bookingData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil dibuat! Data telah tersimpan di sistem.',
                'booking_id' => $booking->id,
                'booking_reference' => $booking->booking_reference
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('BOOKING ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Helper methods
    private function findServiceByType($serviceType)
    {
        $serviceMap = [
            'regular' => 'Pembersihan Rutin',
            'deep' => 'Pembersihan Mendalam', 
            'furniture' => 'Pembersihan Perabot & Furnitur',
            'premium' => 'Paket Premium'
        ];

        $serviceName = $serviceMap[$serviceType] ?? 'Pembersihan Rutin';
        
        $service = Service::where('name', $serviceName)
            ->where('is_active', true)
            ->first();

        if (!$service) {
            $service = Service::where('name', 'LIKE', '%' . $serviceName . '%')
                ->where('is_active', true)
                ->first();
        }
        
        return $service;
    }

    private function generateBookingReference()
    {
        do {
            $reference = 'BOOK-' . Str::upper(Str::random(5)) . '-' . time();
        } while (Booking::where('booking_reference', $reference)->exists());

        return $reference;
    }

    private function calculateTotalAmount($serviceType)
    {
        $prices = [
            'regular' => 100000,
            'deep' => 200000, 
            'furniture' => 250000,
            'premium' => 400000,
        ];

        return $prices[$serviceType] ?? 200000;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with(['service', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load(['service', 'user']);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled'
        ]);

        $booking->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status booking berhasil diupdate'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dihapus'
        ]);
    }

    /**
     * Get booking details for API
     */
    public function getBookingDetails($reference)
    {
        $booking = Booking::with(['service', 'user'])
            ->where('booking_reference', $reference)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }
}