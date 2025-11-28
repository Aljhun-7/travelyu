@extends('layouts.app')
@section('title','Mock Payment')
@section('content')
<h1>Mock Payment for booking: {{ $booking->reference ?? 'N/A' }}</h1>
<p>Method: {{ $method }}</p>
<p>Total: {{ $booking->total ?? '0.00' }}</p>
<form method="post" action="/mock-payment/webhook">
    @csrf
    <input type="hidden" name="reference" value="{{ $booking->reference }}">
    <button type="submit">Simulate successful payment (webhook)</button>
</form>
@endsection
