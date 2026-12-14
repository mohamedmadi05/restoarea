
@extends('layouts.app')

@section('title', $restaurant->nom)

@section('content')

<h1>{{ $restaurant->nom }}</h1>

<div class="card">

    <p>
        {{ $restaurant->description ?? 'No description available.' }}
    </p>

    <hr>

    <h2>Our Dishes</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Dish Name</th>
                <th>Price (DH)</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($restaurant->plats as $plat)
                <tr>
                    <td>{{ $plat->nom }}</td>
                    <td>{{ number_format($plat->prix, 2) }} DH</td>

                    <td>
                        <a href="{{ route('plats.edit', $plat->id) }}" class="btn">
                            Edit
                        </a>

                        <form
                            action="{{ route('plats.destroy', $plat->id) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this dish?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No dishes available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

   
<a href="{{ route('restaurants.addDishes', $restaurant->id) }}" class="btn">
    + Add New Dish
</a>
</div>

@endsection
