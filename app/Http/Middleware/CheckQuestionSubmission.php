<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;
class CheckQuestionSubmission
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
        // Check if the user is authenticated
        if (Auth::check()) {
            // Check if the user has already submitted a question
            $userId = Auth::id();

            // dd($userId);
            $questionSubmission = Result::where('user_id', $userId)->first();
            if ($questionSubmission) {
                // If the user has already submitted a question, redirect or return an error response
                return response()->json(["Message"=>"Not Allowed! You have Already Submitted the Paper."]);            }
        }

        return $next($request);
    }
}
