<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Option;
use App\Models\Category;
use App\Http\Requests\StoreTestRequest;
use App\Models\User;
use Auth;
use Exceptions;
class TestController extends Controller
{
    public function index()
    {
        // dd(123);
        $categories = Category::with(['categoryQuestions' => function ($query) {
                $query->inRandomOrder()
                    ->with(['questionOptions' => function ($query) {
                        $query->inRandomOrder();
                    }]);
            }])
            ->whereHas('categoryQuestions')
            ->get();

        return response()->json(['paper'=>$categories]);
        // return view('client.test', compact('categories'));
    }

    public function store(Request $request)
    {
        // return $request->input('questions');
       
        $options = Option::find(array_values($request->input('questions')));
        // return response($options);
        $result = auth()->user()->userResults()->create([
            'total_points' => $options->sum('points')
        ]);

        $questions = $options->mapWithKeys(function ($option) {
            return [$option->question_id => [
                        'option_id' => $option->id,
                        'points' => $option->points
                    ]
                ];
            })->toArray();

        $result->questions()->sync($questions);
        return response()->json(['result'=>$result->total_points]);

        // return redirect()->route('client.results.show', $result->id);
    }

    public function getTime()
    {
        $categories=Category::first();
        $time=$categories->start;
        $end=$categories->end;

        return response()->json(['startTime'=>$time,
        'endTime'=>$end]);
        // $categories = Category::get();
        // $startTimes = [];
    
        // foreach ($categories as $category) {
        //     $startTimes[] = $category->start;
        // }
    
        // return response($startTimes);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $user->tokens()->delete();
    
        return response()->json(['message' => 'Successfully logged out']);
    }
    
}
