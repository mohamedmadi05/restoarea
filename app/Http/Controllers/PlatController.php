<?php

namespace App\Http\Controllers;

use App\Models\Plat;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class PlatController extends Controller
{
    // Show the add dish form for an existing restaurant
public function create($restaurantId)
{
    $restaurant = Restaurant::findOrFail($restaurantId);

    return view('plats.create', compact('restaurant'));
}
    // Add a dish to an existing restaurant
    public function store(Request $request, $restaurantId)
    {
        $restaurant = Restaurant::findOrFail($restaurantId);

        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
        ]);

        $restaurant->plats()->create($validated);

        return redirect()->route('restaurants.show', $restaurant->id)
            ->with('success', 'Dish added successfully!');
    }

    // Show the edit form
    public function edit($id)
    {
        $plat = Plat::with('restaurant')->findOrFail($id);

        return view('plats.edit', compact('plat'));
    }

    // Update a dish
    public function update(Request $request, $id)
    {
        $plat = Plat::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
        ]);

        $plat->update($validated);

        return redirect()->route('restaurants.show', $plat->restaurant_id)
            ->with('success', 'Dish updated successfully!');
    }

    // Delete a dish
    public function destroy($id)
    {
        $plat = Plat::findOrFail($id);
        $restaurantId = $plat->restaurant_id;

        $plat->delete();

        return redirect()->route('restaurants.show', $restaurantId)
            ->with('success', 'Dish deleted successfully!');
    }
}
