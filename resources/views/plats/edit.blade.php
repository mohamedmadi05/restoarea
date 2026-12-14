
@extends('layouts.app')

@section('title', 'Edit Dish')

@section('content')

<h1>Edit Dish</h1>

<div class="card">

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('plats.update', $plat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Dish Name:</label>

        <input
            type="text"
            name="nom"
            value="{{ old('nom', $plat->nom) }}"
            required
        >

        <br><br>

        <label>Price (DH):</label>

        <input
            type="number"
            name="prix"
            step="0.01"
            min="0"
            value="{{ old('prix', $plat->prix) }}"
            required
        >

        <br><br>

        <button type="submit">Update Dish</button>

        <a href="{{ route('restaurants.show', $plat->restaurant_id) }}" class="btn">
            Cancel
        </a>

    </form>

</div>

@endsection
