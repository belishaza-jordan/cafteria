<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    public function getRecommendations($limit = 5)
    {
        $userId = auth()->id();

        $userOrderedFoods = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $userId)
            ->pluck('food_id')
            ->unique();

        $recommendations = DB::table('order_items')
            ->join('foods', 'order_items.food_id', '=', 'foods.id')
            ->whereNotIn('foods.id', $userOrderedFoods)
            ->selectRaw('foods.id, foods.name, foods.description, foods.price, foods.image, foods.category_id, COUNT(order_items.id) as order_count')
            ->groupBy('foods.id', 'foods.name', 'foods.description', 'foods.price', 'foods.image', 'foods.category_id')
            ->orderByDesc('order_count')
            ->limit($limit)
            ->get();

        return $recommendations;
    }

    public function getTopSelling($limit = 10)
    {
        return DB::table('order_items')
            ->join('foods', 'order_items.food_id', '=', 'foods.id')
            ->selectRaw('foods.id, foods.name, foods.description, foods.price, foods.image, foods.category_id, COUNT(order_items.id) as total_orders, SUM(order_items.quantity) as total_quantity')
            ->groupBy('foods.id', 'foods.name', 'foods.description', 'foods.price', 'foods.image', 'foods.category_id')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }

    public function getSimilarFoods(Food $food, $limit = 5)
    {
        return Food::where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->limit($limit)
            ->get();
    }

    public function show()
    {
        $recommendations = $this->getRecommendations(6);
        $topSelling = $this->getTopSelling(6);

        return view('recommendations.show', compact('recommendations', 'topSelling'));
    }
}
