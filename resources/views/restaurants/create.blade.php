
@extends('layouts.app')

@section('title', $restaurant ? 'Add Dishes' : 'Add Restaurant')

@section('content')

<h1>
    {{ $restaurant ? 'Add Dishes to ' . $restaurant->nom : 'Add a Restaurant and Its Dishes' }}
</h1>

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

    <form
        action="{{ $restaurant ? route('restaurants.saveDishes', $restaurant->id) : route('restaurants.store') }}"
        method="POST"
    >
        @csrf

        <h2>Restaurant Information</h2>

        <label>Restaurant Name:</label>
        <input
            type="text"
            name="nom"
            value="{{ old('nom', $restaurant->nom ?? '') }}"
            {{ $restaurant ? 'readonly' : 'required' }}
        >

        <br><br>

        <label>Description:</label>
        <textarea
            name="description"
            rows="4"
            {{ $restaurant ? 'readonly' : '' }}
        >{{ old('description', $restaurant->description ?? '') }}</textarea>

        <hr>

        @if($restaurant)

            <h2>Existing Dishes</h2>

            @foreach($restaurant->plats as $index => $plat)

                <div class="card plat">

                    <h3>Dish {{ $index + 1 }}</h3>

                    <label>Dish Name:</label>
                    <input
                        type="text"
                        value="{{ $plat->nom }}"
                        readonly
                    >

                    <br><br>

                    <label>Price (DH):</label>
                    <input
                        type="text"
                        value="{{ number_format($plat->prix, 2) }}"
                        readonly
                    >

                    <br><br>

                    <a
                        href="{{ route('plats.edit', $plat->id) }}"
                        class="btn"
                    >
                        Edit Dish
                    </a>

                </div>

            @endforeach

            <hr>

        @endif

        <h2>
            {{ $restaurant ? 'Add New Dishes' : 'Restaurant Dishes' }}
        </h2>

        <div id="plats-container">

            <div class="card plat">

                <h3>
                    Dish {{ $restaurant ? $restaurant->plats->count() + 1 : 1 }}
                </h3>

                <label>Dish Name:</label>

                <input
                    type="text"
                    name="plats[{{ $restaurant ? $restaurant->plats->count() : 0 }}][nom]"
                    required
                >

                <br><br>

                <label>Price (DH):</label>

                <input
                    type="number"
                    name="plats[{{ $restaurant ? $restaurant->plats->count() : 0 }}][prix]"
                    step="0.01"
                    min="0"
                    required
                >

            </div>

        </div>

        <br>

        <button type="button" onclick="addPlat()">
            + Add Another Dish
        </button>

        <br><br>

        <button type="submit">
            {{ $restaurant ? 'Save New Dishes' : 'Save Restaurant and Dishes' }}
        </button>

        <a
            href="{{ $restaurant ? route('restaurants.show', $restaurant->id) : route('restaurants.index') }}"
            class="btn"
        >
            Cancel
        </a>

    </form>

</div>

<script>

    let platIndex = {{ $restaurant ? $restaurant->plats->count() : 1 }};

    function addPlat() {

        const container = document.getElementById('plats-container');

        const div = document.createElement('div');

        div.classList.add('card', 'plat');

        div.innerHTML = `
            <h3>Dish ${platIndex + 1}</h3>

            <label>Dish Name:</label>

            <input
                type="text"
                name="plats[${platIndex}][nom]"
                required
            >

            <br><br>

            <label>Price (DH):</label>

            <input
                type="number"
                name="plats[${platIndex}][prix]"
                step="0.01"
                min="0"
                required
            >

            <br><br>

            <button type="button" onclick="this.parentElement.remove()">
                Remove Dish
            </button>
        `;

        container.appendChild(div);

        platIndex++;

    }

</script>

@endsection
