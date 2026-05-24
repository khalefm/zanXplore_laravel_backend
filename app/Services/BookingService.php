<?php

namespace App\Services;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class BookingService
{
    public function createBooking(array $data)
    {
        // Generate booking code
        $bookingCode = 'ZNX-' . date('Y') . '-' . rand(1000, 9999);

        // Save booking
        $booking = Booking::create([
            'trip_id' => $data['tripId'],
            'booking_code' => $bookingCode,
            'booking_date' => $data['bookingDate'],
            'adults' => $data['adults'],
            'children' => $data['children'],
            'customer_name' => $data['customerName'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'location' => $data['location'],
            'requests' => $data['requests'],
            'total_price' => $data['totalPrice'],
            'status' => 'PENDING'
        ]);

        // Generate invoice PDF
        $pdfPath = $this->generateInvoice($booking);

        // Update invoice path
        $booking->invoice_path = $pdfPath;
        $booking->save();

        // Send email
        $this->sendBookingEmail($booking, $pdfPath);

        return $booking;
    }

    // PDF GENERATOR
    private function generateInvoice($booking)
    {
        $pdf = Pdf::loadView('invoices.booking', [
            'booking' => $booking
        ]);

        $fileName = 'invoice-' . $booking->booking_code . '.pdf';

        $path = storage_path('app/public/invoices/' . $fileName);

        $pdf->save($path);

        return 'storage/invoices/' . $fileName;
    }

    // EMAIL SENDER
    private function sendBookingEmail($booking, $pdfPath)
    {
        Mail::send([], [], function ($message) use ($booking, $pdfPath) {

            $message->to($booking->email)
                ->subject('Booking Confirmation - ' . $booking->booking_code)

                ->html("
                    <h2>Booking Confirmed</h2>

                    <p>Dear {$booking->customer_name},</p>

                    <p>Your booking has been received successfully.</p>

                    <p>
                        <strong>Booking Code:</strong>
                        {$booking->booking_code}
                    </p>

                    <p>
                        <strong>Total:</strong>
                        \${$booking->total_price}
                    </p>

                    <p>
                        Please find attached invoice PDF.
                    </p>

                    <br>

                    <p>Thank you for choosing us.</p>
                ")

                ->attach($pdfPath);
        });
    }
}