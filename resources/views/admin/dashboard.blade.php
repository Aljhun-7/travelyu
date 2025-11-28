{{-- resources/views/admin/dashboard.blade.php --}}
<x-admin>

@section('title', 'Admin Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Dashboard</h2>

</div>

<!-- FIX: Wrap dashboard stats to avoid undefined variable errors -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h5>Total Bookings</h5>
            <h2>{{ $totalBookings ?? 0 }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h5>Hotel Only</h5>
            <h2>{{ $hotelOnly ?? 0 }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h5>Tourist Packages</h5>
            <h2>{{ $touristBookings ?? 0 }}</h2>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-3">
            <h4>Revenue Summary</h4>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-3">
            <h4>Booking Breakdown</h4>
            <canvas id="bookingTypeChart"></canvas>
        </div>
    </div>
</div>

<div class="card shadow-sm p-3 mt-4">
    <h4>Recent Bookings</h4>
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Booking Type</th>
                <th>People</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentBookings ?? [] as $b)
                <tr>
                    <td>{{ $b->code }}</td>
                    <td>{{ $b->user->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($b->booking_type) }}</td>
                    <td>{{ $b->num_people }}</td>
                    <td>₱{{ number_format($b->total_price) }}</td>
                    <td>{{ ucfirst($b->payment_status) }}</td>
                    <td>{{ $b->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No bookings found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Prevent JS errors if variables are empty
const revenueLabels = @json($monthlyLabels ?? []);
const revenueData = @json($monthlyRevenue ?? []);

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: revenueLabels,
        datasets: [{ label: 'Monthly Revenue', data: revenueData }]
    }
});

new Chart(document.getElementById('bookingTypeChart'), {
    type: 'doughnut',
    data: {
        labels: ['Hotel Only', 'Tourist Package'],
        datasets: [{ data: [{{ $hotelOnly ?? 0 }}, {{ $touristBookings ?? 0 }}] }]
    }
});
</script>

@endsection

</x-admin>
