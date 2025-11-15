<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create() {
        return view('booking');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
            'alamat' => 'required',
            'layanan' => 'required',
        ]);

        Booking::create($request->all());
        return redirect('/booking')->with('success', 'Booking berhasil!');
    }

    public function index() {
        $bookings = Booking::latest()->get();
        return view('admin.bookings', compact('bookings'));
    }
}
