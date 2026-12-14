<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RestaurantController extends Controller
{
    // Display all restaurants
    public function index()
    {
        $restaurants = Restaurant::with('plats')->get();

        return view('restaurants.index', compact('restaurants'));
    }

    // Show the restaurant creation page
    // Also supports loading an existing restaurant
    public function create($id = null)
    {
        $restaurant = null;

        if ($id !== null) {
            $restaurant = Restaurant::with('plats')->findOrFail($id);
        }

        return view('restaurants.create', compact('restaurant'));
    }

    // Create a new restaurant with its initial dishes
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100|unique:restaurants,nom',
            'description' => 'nullable|string',
            'plats' => 'required|array|min:1',
            'plats.*.nom' => 'required|string|max:100',
            'plats.*.prix' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $restaurant = Restaurant::create([
                'nom' => $validated['nom'],
                'description' => $validated['description'] ?? null,
            ]);

            foreach ($validated['plats'] as $plat) {
                $restaurant->plats()->create($plat);
            }
        });

        return redirect()->route('restaurants.index')
            ->with('success', 'Restaurant added successfully!');
    }

    // Add new dishes to an existing restaurant
    public function addDishes(Request $request, $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $validated = $request->validate([
            'plats' => 'required|array|min:1',
            'plats.*.nom' => 'required|string|max:100',
            'plats.*.prix' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($restaurant, $validated) {
            foreach ($validated['plats'] as $plat) {
                $restaurant->plats()->create($plat);
            }
        });

        return redirect()->route('restaurants.show', $restaurant->id)
            ->with('success', 'New dishes added successfully!');
    }

    // Show restaurant details and dishes
    public function show($id)
    {
        $restaurant = Restaurant::with('plats')->findOrFail($id);

        return view('restaurants.show', compact('restaurant'));
    }

    // Show restaurant edit page
    public function edit($id)
    {
        $restaurant = Restaurant::findOrFail($id);

        return view('restaurants.edit', compact('restaurant'));
    }

    // Update restaurant information
    public function update(Request $request, $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('restaurants', 'nom')->ignore($restaurant->id),
            ],
            'description' => 'nullable|string',
        ]);

        $restaurant->update($validated);

        return redirect()->route('restaurants.index')
            ->with('success', 'Restaurant updated successfully!');
    }

    // Delete restaurant
    public function destroy($id)
    {
        $restaurant = Restaurant::findOrFail($id);

        try {
            $restaurant->delete();

            return redirect()->route('restaurants.index')
                ->with('success', 'Restaurant deleted successfully!');
        } catch (QueryException $e) {
            return redirect()->route('restaurants.index')
                ->with('error', 'Cannot delete this restaurant because it still has dishes!');
        }
    }
}
