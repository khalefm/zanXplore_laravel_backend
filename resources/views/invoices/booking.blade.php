<!DOCTYPE html>
<html>
<head>
    <title>Booking Invoice</title>
</head>
<body>

<h1>Booking Invoice</h1>

<hr>

<p>
    <strong>Booking Code:</strong>
    {{ $booking->booking_code }}
</p>

<p>
    <strong>Name:</strong>
    {{ $booking->customer_name }}
</p>

<p>
    <strong>Email:</strong>
    {{ $booking->email }}
</p>

<p>
    <strong>Phone:</strong>
    {{ $booking->phone }}
</p>

<p>
    <strong>Total:</strong>
    ${{ $booking->total_price }}
</p>

<p>
    <strong>Date:</strong>
    {{ $booking->booking_date }}
</p>

<hr>

<h3>Thank you for booking with us!</h3>

</body>
</html>