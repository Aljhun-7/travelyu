<x-layout>

@section('title', $package->name)

@section('content')

<div class="row mb-4">
    <div class="col-md-8">
        <h2>{{ $package->name }}</h2>
        <p>{{ $package->description }}</p>
        <p><strong>Price: ₱{{ number_format($package->price,2) }}</strong></p>

        <h5>Included Tourist Spots:</h5>
        <ul>
            @foreach ($package->spots as $spot)
                <li>{{ $spot->name }} ({{ ucfirst($spot->type) }})</li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-4">
        <h4>Hotel & Shuttle Info</h4>
        <p><strong>Hotel:</strong> {{ $hotel->name }}</p>
        <p>Common Rooms: {{ $hotel->common_rooms }}</p>
        <p>Standard Rooms: {{ $hotel->standard_rooms }}</p>
        <p>Premium Rooms: {{ $hotel->premium_rooms }}</p>
        <p>Available Shuttles: {{ $hotel->shuttles }}</p>
    </div>
</div>

<a href="{{ url('/booking') }}" class="btn btn-success">Book Now</a>

@endsection
</x-layout>
