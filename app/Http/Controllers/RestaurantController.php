<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantController extends Controller
{

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();


        try {
            Restaurant::create($validated);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function create()
    {
        $query = Restaurant::orderBy('name');

        $query->addColumn();
    }


    public function show($id)
    {
        $restaurant = Restaurant::with('reviews', 'stat')->find($id);

        if (!$restaurant) {
            return response()->json([
                'message' => 'not found'
            ], 404);
        }

        return response()->json([
            'data' => $restaurant,
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();


        try {
            $restaurant = Restaurant::find($id);
            if (!$restaurant) {
                return response()->json([
                    'message' => 'not found'
                ], 404);
            }
            $restaurant->update($validated);


            return response()->json([
                'message' => 'Restaurant updated successfully',
                'data' => $restaurant
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function delete($id)
    {

        $restaurant = Restaurant::find($id);

        if (!$restaurant) {

            return response()->json([
                'message' => 'not found'
            ]);
        }

        try {
            $restaurant->delete();

            return response()->json([
                'message' => 'Restaurant deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
