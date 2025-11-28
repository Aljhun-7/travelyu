<x-layout>

@section('title', 'Booking')

@section('content')

<h2>Make a Booking</h2>

<form method="POST" action="/booking/store">
@csrf

<div class="row">
<div class="col-md-8">

    <div class="mb-3">
        <label>Number of People (max 13)</label>
        <input type="number" id="num_people" name="num_people" max="13" class="form-control" required>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label>Number of Nights</label>
            <input type="number" id="num_nights" name="num_nights" class="form-control" min="1" value="1">
        </div>
        <div class="col">
            <label>Start Date</label>
            <input type="date" id="start_date" class="form-control" name="start_date" required>
        </div>
    </div>

    <div class="mb-3">

    </div>

    <div class="mb-3">
        <label>Booking Type</label><br>
        <input type="radio" name="booking_type" value="hotel" checked> Hotel Only
        <input type="radio" name="booking_type" value="tourist" class="ms-3"> Tourist Package
    </div>

    <div class="mb-3">
        <label>Room Type</label>
        <select class="form-control" id="room_type" name="room_type">
            <option value="none" data-price="0">Select a Room Type</option>
            <option value="Common" data-price="800">Common (₱800)</option>
            <option value="Standard" data-price="1200">Standard (₱1200)</option>
            <option value="Premium" data-price="1800">Premium (₱1800)</option>
        </select>
    </div>

    <div id="packageSelect" class="mb-3" style="display:none;">
        <label>Select Package</label>
        <select class="form-control" id="package_id" name="package_id">
            @foreach ($packages as $p)
                <option value="{{ $p->id }}" data-price="{{ $p->price }}">
                    {{ $p->name }} – ₱{{ $p->price }}
                </option>
            @endforeach
        </select>
    </div>

</div>

<div class="col-md-4">
    <h4>Booking Summary</h4>
    <div class="card p-3 shadow-sm">
        <p><strong>Room Price:</strong> ₱<span id="roomPrice">0</span></p>
        <p><strong>Package Price:</strong> ₱<span id="packagePrice">0</span></p>
        <hr>
        <p><strong>Total Price:</strong> ₱<span id="totalPrice">0</span></p>
    </div>

    <div class="mt-3">
        <label>Payment Method</label>
        <select class="form-control" name="payment_method">
            <option value="hotel">Pay at Hotel</option>
            <option value="gcash">GCash</option>
            <option value="maya">Maya</option>
        </select>
    </div>
    <input type="hidden" id="total_price" name="total_price">
    <button class="btn btn-success w-100 mt-4">Book Now</button>
</div>
</div>

</form>

<script>
// Show/hide package dropdown
document.querySelectorAll("input[name='booking_type']").forEach(r => {
    r.addEventListener("change", () => {
        document.getElementById("packageSelect").style.display =
            r.value === "tourist" ? "block" : "none";
        calculateTotal();
    });
});

// Price Calculator

function calculateTotal() {
    let room = document.getElementById("room_type");
    let roomBase = parseInt(room.selectedOptions[0].dataset.price || 0);

    let isTourist = document.querySelector("input[name='booking_type']:checked").value === "tourist";
    let pkg = document.getElementById("package_id");
    let packageBase = isTourist ? parseInt(pkg.selectedOptions[0].dataset.price || 0) : 0;

    let numPeople = parseInt(document.getElementById("num_people").value) || 1;
    let numNights = parseInt(document.getElementById("num_nights").value) || 1;

    // Multiply by people and nights
    let roomPrice = roomBase * numPeople * numNights;
    let packagePrice = packageBase * numPeople * numNights;

    let total = roomPrice + packagePrice;

    // Update UI
    document.getElementById("roomPrice").innerText = roomPrice.toLocaleString();
    document.getElementById("packagePrice").innerText = packagePrice.toLocaleString();
    document.getElementById("totalPrice").innerText = total.toLocaleString();

// Attach listeners
document.getElementById("room_type").addEventListener("change", calculateTotal);
document.getElementById("package_id").addEventListener("change", calculateTotal);
document.getElementById("num_people").addEventListener("input", calculateTotal);
document.getElementById("num_nights").addEventListener("input", calculateTotal);
}
// Initial Calculate
calculateTotal();


</script>

@endsection

</x-layout>
