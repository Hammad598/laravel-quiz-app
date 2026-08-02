<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;
use App\Models\UserPaperProgress;
use App\Models\Category;

class CheckQuestionSubmission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle($request, Closure $next)
    // {
    //     // Check if the user is authenticated
    //     if (Auth::check()) {
    //         // Check if the user has already submitted a question
    //         $userId = Auth::id();

    //         // dd($userId);
    //         $questionSubmission = Result::where('user_id', $userId)->first();
    //         if ($questionSubmission) {
    //             // If the user has already submitted a question, redirect or return an error response
    //             return response()->json(["Message"=>"Not Allowed! You have Already Submitted the Paper."]);            }
    //     }

    //     return $next($request);
    // }

    // public function handle($request, Closure $next)
    // {
    //     // Check if the user is authenticated
    //     if (Auth::check()) {
    //         $userId = Auth::id();

    //         // Get the current paper submission progress for the user
    //         $currentPaperProgress = UserPaperProgress::where('user_id', $userId)->first();

    //         // If progress exists, check if all papers are submitted
    //         if ($currentPaperProgress) {
    //             $currentPaperId = $currentPaperProgress->current_paper_id;

    //             // Check if this paper is the one that the user should submit next
    //             $nextPaper = Category::where('id', '>', $currentPaperId)->orderBy('id')->first();

    //             // If there is no next paper, it means all papers are submitted
    //             if (!$nextPaper) {
    //                 return response()->json(["Message" => "Not Allowed! You have already submitted all papers."]);
    //             }

    //             // // Ensure the request is submitting the correct paper
    //             // if ($request->input('subject_id') != $nextPaper->id) {
    //             //     return response()->json(["Message" => "Not Allowed! Please submit the papers in order."]);
    //             // }
    //         }
    //     }

    //     return $next($request);
    // }

    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            $userId = Auth::id();

            // Get the current paper submission progress for the user
            $currentPaperProgress = UserPaperProgress::where('user_id', $userId)->first();

            // If progress exists, check if the next paper is valid
            if ($currentPaperProgress) {
                $currentPaperId = $currentPaperProgress->current_paper_id;

                // Check if the requested paper is the next one
                $nextPaper = Category::where('id', '<=', $currentPaperId)->orderBy('id', 'desc')->first();

                
            }
        }

        return $next($request);
    }


}
