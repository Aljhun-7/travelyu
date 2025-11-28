<x-admin>

@section('title', 'Booking History')

@section('content')

<h2 class="mb-4">Booking History</h2>

<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">Back to Dashboard</a>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <label for="start_date" class="form-label">Start Date</label>
        <input type="date" name="start_date" id="start_date"
               value="{{ request('start_date') }}" class="form-control">
    </div>

    <div class="col-md-4">
        <label for="end_date" class="form-label">End Date</label>
        <input type="date" name="end_date" id="end_date"
               value="{{ request('end_date') }}" class="form-control">
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">Filter</button>

        <a href="{{ route('admin.history') }}" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>


<div class="card shadow-sm p-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Code</th>
                <th>Customer</th>
                <th>Booking Type</th>
                <th>People</th>
                <th>Nights</th>
                <th>Total Price</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td>{{ $b->booking_code }}</td>
                    <td>{{ $b->email }}</td>
                    <td>{{ ucfirst($b->booking_type) }}</td>
                    <td>{{ $b->num_people }}</td>
                    <td>{{ $b->num_nights }}</td>
                    <td>₱{{ number_format($b->total_price) }}</td>
                    <td>{{ strtoupper($b->payment_method) }}</td>
                    <td>{{ ucfirst($b->payment_status) }}</td>
                    <td>{{ $b->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No bookings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
</div>

@endsection

</x-admin>
