<x-layout>

@section('content')
<h2>Mock Payment</h2>

<div class="card p-3 shadow-sm mb-3">
    <p><strong>Number of People:</strong> {{ $booking->num_people }}</p>
    <p><strong>Nights:</strong> {{ $booking->num_nights }}</p>
    <p><strong>Room Cost:</strong> ₱{{ number_format($booking->room_price) }}</p>

    @if($booking->package_price)
    <p><strong>Package Cost:</strong> ₱{{ number_format($booking->package_price) }}</p>
    @endif

    <p><strong>Total:</strong> ₱{{ number_format($booking->total_price) }}</p>

</div>

<form action="{{ route('booking.payment.confirm', $booking->booking_code) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-success">Confirm Payment</button>
</form>
@endsection
</x-layout>
