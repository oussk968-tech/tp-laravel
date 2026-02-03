@extends('layouts.app')

@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">
        ← Retour
    </a>

    <div class="card">
        <div class="card-body">
            <img src="{{ asset('images/' . $product['image']) }}"
                 class="mb-3"
                 style="max-width: 300px">

            <h3>{{ $product['title'] }}</h3>
            <p class="text-success">{{ $product['price'] }}</p>
            <p>{{ $product['description'] }}</p>
        </div>
    </div>
@endsection
