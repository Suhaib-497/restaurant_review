<?php

namespace App\Http\Controllers;

use App\Models\RestaurantStat;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\isEmpty;

class ReviewController extends Controller
{

    public function store(Request $request)
    {



        // Validation rules
        $rules = [
            'restaurant_id' => 'required|integer|exists:restaurants,id|min:1',
            'user_id' => 'required|integer|exists:users,id|min:1',
            'text' => 'required|string|min:10|max:500',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $response = Http::post('http://127.0.0.1:8001/analyze', [
            'text' => $validated['text']
        ]);
        $result = $response->json();

        $polarity = $result['polarity'];
        try {
            DB::beginTransaction();
            $restaurant = Review::create([
                'restaurant_id' => $validated['restaurant_id'],
                'user_id' => $validated['user_id'],
                'text' => $validated['text'],
                'sentiment_score' => $polarity,

            ]);
            $restaurant->stat()->UpdateOrCreate(
                ['restaurant_id' => $validated['restaurant_id']],
                [
                    'review_count' => DB::raw('review_count + 1'),
                    'sentiment_sum' => DB::raw('sentiment_sum+' . $polarity),
                ]

            );
            $stats = $restaurant->stat()->first();
            if ($stats->review_count > 0) {

                $restaurant->stat()->update(['sentiment_avg' => $stats->sentiment_sum / $stats->review_count]);
            }
            DB::commit();

            return response()->json([
                'message' => 'successfull',
                'sentiment_score' => $stats->sentiment_sum
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function show($restaurantId)
    {
        $reviews = Review::where('restaurant_id', $restaurantId)->latest()->get();
        if ($reviews . isEmpty()) {
            return response()->json([
                'message' => 'reviews found',
                'reviews' => $reviews,
            ], 200);
        } else {
            return response()->json([
                'message' => 'review not found',
                'id' => $restaurantId
            ], 404);
        }
    }

    public function delete($id)
    {
        $review = Review::find($id);

        if ($review) {
            $review->delete();
            return response()->json([
                'message' => 'deleted successfully',
                'id' => $id
            ], 200);
        } else {
            return response()->json([
                'message' => 'review not found',
                'id' => $id
            ], 404);
        }
    }
    public function update(Request $request, $id)
    {

        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'message' => 'review not found'
            ], 404);
        }
        $rules = [
            'restaurant_id' => 'required|integer|exists:restaurants,id|min:1',
            'user_id' => 'required|integer|exists:users,id|min:1',
            'text' => 'required|string|min:10|max:500',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $response = Http::post('http://127.0.0.1:8001/analyze', [
            'text' => $validated['text']
        ]);

        $result = $response->json();


        $polarity = $result['polarity'];
        try {
            DB::beginTransaction();
            $review->update([
                'restaurant_id' => $validated['restaurant_id'],
                'user_id' => $validated['user_id'],
                'text' => $validated['text'],
                'sentiment_score' => $polarity,

            ]);
            $review->stat()->update(
                [
                    'restaurant_id' => $validated['restaurant_id'],
                    'sentiment_sum' => DB::raw('sentiment_sum+' . $polarity),
                ]

            );
            $stats = $review->stat()->first();
            if ($stats->review_count > 0) {

                $review->stat()->update(['sentiment_avg' => $stats->sentiment_sum / $stats->review_count]);
            }
            DB::commit();

            return response()->json([
                'message' => 'successfully updated review',

            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
