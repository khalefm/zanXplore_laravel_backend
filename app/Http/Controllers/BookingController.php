<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BookingService;

class BookingController extends Controller
{
    private $service;

    public function __construct(BookingService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $booking = $this->service->createBooking($request->all());

        return response()->json([
            'message' => 'Booking created successfully',
            'data' => $booking
        ]);
    }
}
