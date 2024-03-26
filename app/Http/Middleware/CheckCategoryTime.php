<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Category;
use Carbon\Carbon;
class CheckCategoryTime
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        $current_time = Carbon::now();
        $categories = Category::all();
        // dd($categories);

        foreach ($categories as $category) {
            // dd($category->start, $category->end);
            $start_time = Carbon::createFromFormat('Y-m-d H:i:s', $category->start);
            $end_time = Carbon::createFromFormat('Y-m-d H:i:s', $category->end);
            // dd($category->start_time, $category->end_time);
            if ($current_time->between($start_time, $end_time)) {
                return $next($request);
            } elseif ($current_time < $start_time) {
                return response()->json(["Please Wait!! The  Paper Time will Start at ."]);
            } else {
                return response()->json(["Oops!  the  Paper Time End."]);
            }
        }

        
    }
}
