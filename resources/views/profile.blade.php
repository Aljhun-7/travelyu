{{-- profile.blade.php --}}
<x-layout>
@section('title','Profile')
@section('content')

<h2>Your Bookings</h2>

@if($booking->isEmpty())
    <p>You have no bookings yet.</p>
@else
    @foreach($booking as $b) {{-- here $b is defined by the loop --}}
    <div class="card p-3 mb-3 shadow-sm">
        <h5>Booking #{{ $b->id }}</h5>

        <p><strong>Booking Type:</strong> {{ ucfirst($b->booking_type) }}</p>

        @if($b->booking_type === "hotel")
            <p><strong>Room Type:</strong> {{ $b->room_type }}</p>
        @else
            <p><strong>Package:</strong> {{ optional($b->package)->name ?? 'N/A' }}</p>
        @endif

        <p><strong>People:</strong> {{ $b->num_people }}</p>
        <p><strong>Nights:</strong> {{ $b->num_nights }}</p>

        <p><strong>Check In:</strong> {{ $b->start_date->format('M j, Y') }}</p>

        <p><strong>Total Price:</strong> ₱{{ $b->total_price, 2 }}</p>

        <p><strong>Payment Status:</strong> {{ ucfirst($b->payment_status) }}</p>
    </div>
    @endforeach
@endif

@endsection
</x-layout>
