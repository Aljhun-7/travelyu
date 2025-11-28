<x-layout>

@section('title', 'Tour Packages')

@section('content')

<h2 class="mb-4">Main Tour Packages</h2>

<div class="row">
@foreach ($mainPackages as $m)
<div class="col-md-4 mb-4">
    <div class="card shadow-sm">
        <img src="{{ asset($m->image) }}" class="card-img-top">
        <div class="card-body">
            <h5>{{ $m->name }}</h5>
            <p>{{ $m->description }}</p>
            <p><strong>₱{{ $m->price }}</strong></p>
            <a href="/package/{{ $m->id }}" class="btn btn-primary">View Package</a>
        </div>
    </div>
</div>
@endforeach
</div>

<hr class="my-5">

<h3>Mini Packages</h3>
<div class="row">
@foreach ($miniPackages as $p)
<div class="col-md-3 mb-4">
    <div class="card">
        <img src="{{ asset($p->image) }}" class="card-img-top">
        <div class="card-body">
            <h6>{{ $p->name }}</h6>
            <p>₱{{ $p->price }}</p>
            <a href="/package/{{ $p->id }}" class="btn btn-sm btn-outline-primary">View</a>
        </div>
    </div>
</div>
@endforeach
</div>

@endsection
</x-layout>
