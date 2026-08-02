<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Option;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreTestRequest;
use App\Models\User;
use App\Models\UserTestPicture;
use Auth;
use Exceptions;
class TestController extends Controller
{
    public function index1()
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
    }

    public function index()
    {
        $userId = auth()->id(); // Get the current authenticated user ID
    
        $categories = Category::with(['categoryQuestions' => function ($query) {
                $query->inRandomOrder()
                      ->with(['questionOptions' => function ($query) {
                          $query->inRandomOrder();
                      }]);
            }])
            ->whereDoesntHave('submittedByUsers', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
    
        return response()->json(['paper' => $categories]);
    }
    

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'questions.*.option_id' => 'required|exists:options,id',
            'questions.*.category_questions_id' => 'required|exists:questions,id',
            'questions.*.id' => 'required|exists:categories,id',  // Assuming categories is the table for subject IDs
    
        ]);
    
        $questionAnswers = $request->input('questions');
        $categoryId = $request->input('questions.0.id');  // Assuming category_id is in the first question
    
        // Get the authenticated user
        $user = auth()->user();
    
        // Fetch existing submissions for the user
        $existingSubmissions = $user->userResults()->with('questions')
            ->get()
            ->pluck('questions')
            ->flatten()
            ->pluck('pivot')
            ->map(function($pivot) {
                return [
                    'question_id' => $pivot->question_id,
                    'option_id' => $pivot->option_id
                ];
            })
            ->toArray();
    
        // Convert existing submissions to an associative array for quick lookup
        $existingSubmissionsAssoc = [];
        foreach ($existingSubmissions as $submission) {
            $existingSubmissionsAssoc[$submission['question_id']] = $submission['option_id'];
        }
    
        // Filter out already submitted questions
        $newQuestionAnswers = array_filter($questionAnswers, function ($qa) use ($existingSubmissionsAssoc) {
            return !isset($existingSubmissionsAssoc[$qa['category_questions_id']]) || $existingSubmissionsAssoc[$qa['category_questions_id']] != $qa['option_id'];
        });
    
        // If there are no new question answers, return early
        if (empty($newQuestionAnswers)) {
            return response()->json([
                'success' => true,
                'message' => 'No new questions to submit',
                'result' => $user->userResults()->sum('total_points'),
                'next_paper' => null
            ]);
        }
    
        // Retrieve option IDs from the new question-answer pairs
        $newOptionIds = array_column($newQuestionAnswers, 'option_id');
    
        // Retrieve options based on option IDs
        $newOptions = Option::whereIn('id', $newOptionIds)->get();
    
        // Calculate points for new submissions
        $newPoints = $newOptions->sum('points');
    
        // Update total points with new points
        $newTotalPoints = $user->userResults()->sum('total_points') + $newPoints;
    
        // Create user result for new points
        $result = $user->userResults()->create([
            'total_points' => $newPoints  // Only store the new points in this result
        ]);
    
        // Prepare data for syncing
        $questionsData = [];
        foreach ($newQuestionAnswers as $qa) {
            $optionId = $qa['option_id'];
            $questionId = $qa['category_questions_id'];
            $option = $newOptions->firstWhere('id', $optionId);
    
            if ($option) {
                $questionsData[] = [
                    'question_id' => $questionId,
                    'option_id' => $optionId,
                    'points' => $option->points,
                ];
            }
        }
    
        // Sync data
        $result->questions()->syncWithoutDetaching($questionsData);
    
        // Record that the user has submitted this category
        // Add entry in category_user table
        $user->categories()->attach($categoryId);
    
        // Return response with questions and options for the next paper
        return response()->json([
            'success' => true,
            'message' => 'Question paper submitted successfully',
            'result' => $newTotalPoints,
            'next_paper' => null  // You may handle next paper logic as per your application
        ]);
    }
    
    


    public function store1(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'questions.*.option_id' => 'required|exists:options,id',
            'questions.*.category_questions_id' => 'required|exists:questions,id',
            'questions.*.id' => 'required|exists:categories,id',  // Assuming categories is the table for subject IDs

        ]);

        $questionAnswers = $request->input('questions');

        // Get the authenticated user
        $user = auth()->user();

        // Fetch existing submissions for the user
        $existingSubmissions = $user->userResults()->with('questions')
            ->get()
            ->pluck('questions')
            ->flatten()
            ->pluck('pivot')
            ->map(function($pivot) {
                return [
                    'question_id' => $pivot->question_id,
                    'option_id' => $pivot->option_id
                ];
            })
            ->toArray();

        // Convert existing submissions to an associative array for quick lookup
        $existingSubmissionsAssoc = [];
        foreach ($existingSubmissions as $submission) {
            $existingSubmissionsAssoc[$submission['question_id']] = $submission['option_id'];
        }

        // Filter out already submitted questions
        $newQuestionAnswers = array_filter($questionAnswers, function ($qa) use ($existingSubmissionsAssoc) {
            return !isset($existingSubmissionsAssoc[$qa['category_questions_id']]) || $existingSubmissionsAssoc[$qa['category_questions_id']] != $qa['option_id'];
        });

        // If there are no new question answers, return early
        if (empty($newQuestionAnswers)) {
            return response()->json([
                'success' => true,
                'message' => 'No new questions to submit',
                'result' => $user->userResults()->sum('total_points'),
                'next_paper' => null
            ]);
        }

        // Retrieve option IDs from the new question-answer pairs
        $newOptionIds = array_column($newQuestionAnswers, 'option_id');

        // Retrieve options based on option IDs
        $newOptions = Option::whereIn('id', $newOptionIds)->get();

        // Calculate points for new submissions
        $newPoints = $newOptions->sum('points');

        // Update total points with new points
        $newTotalPoints = $user->userResults()->sum('total_points') + $newPoints;

        // Create user result for new points
        $result = $user->userResults()->create([
            'total_points' => $newPoints  // Only store the new points in this result
        ]);

        // Prepare data for syncing
        $questionsData = [];
        foreach ($newQuestionAnswers as $qa) {
            $optionId = $qa['option_id'];
            $questionId = $qa['category_questions_id'];
            $option = $newOptions->firstWhere('id', $optionId);

            if ($option) {
                $questionsData[] = [
                    'question_id' => $questionId,
                    'option_id' => $optionId,
                    'points' => $option->points,
                ];
            }
        }

        // Sync data
        $result->questions()->syncWithoutDetaching($questionsData);

        // Fetch the user's current paper progress
        $currentPaperProgress = $user->paperProgress;

        $nextPaperWithQuestions = null; // Initialize the variable

        if ($currentPaperProgress) {
            // Determine the next paper (assume paper IDs are sequential)
            $nextPaper = Category::where('id', '>', $currentPaperProgress->current_paper_id)->orderBy('id')->first();

            if ($nextPaper) {
                // Fetch questions and options for the next paper, including options
                $nextPaperWithQuestions = Category::with(['questions.options'])->find($nextPaper->id);

                // Update the user's current paper progress
                $currentPaperProgress->update([
                    'current_paper_id' => $nextPaper->id
                ]);
            }
        } else {
            // This is the first paper submission for the user
            $firstPaperId = $questionAnswers[0]['id'];  // Assuming 'id' is the current paper's ID
            $nextPaper = Category::where('id', '>', $firstPaperId)->orderBy('id')->first();

            if ($nextPaper) {
                // Fetch questions and options for the next paper, including options
                $nextPaperWithQuestions = Category::with(['questions.options'])->find($nextPaper->id);

                // Create the user's current paper progress
                $user->paperProgress()->create([
                    'current_paper_id' => $nextPaper->id
                ]);
            }
        }

        // Return response with questions and options for the next paper
        return response()->json([
            'success' => true,
            'message' => 'Question paper submitted successfully',
            'result' => $newTotalPoints,
            'next_paper' => $nextPaperWithQuestions  // Include the next paper details with questions and options in the response
        ]);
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

    public function tabChange()
    {
        $user=Auth::user();
        dd($user);
    }




    public function uploadPicture1(Request $request)
    {
        $user = auth()->user()->id;
        // Validate the request
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|integer|exists:users,id',
            'test_id' => 'required|integer|exists:categories,id',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // Get the validated data
        $data = $validator->validated();
        // Store the picture
        if ($request->hasFile('picture')) {
            // $path = $request->file('picture')->store('public/uploads');
            $path = $request->file('picture')->store('uploads', 'public');
            error_log($path);

            // Store the path in the database or perform any other required action
            // Assuming you have a UserTestPicture model
            \App\Models\UserTestPicture::create([
                'user_id' => $user,
                'test_id' => $data['test_id'],
                'path' => $path,
            ]);

            return response()->json(['message' => 'Picture uploaded successfully', 'path' => $path], 201);
        }

        return response()->json(['error' => 'Failed to upload picture'], 500);
    }

    public function uploadPicture(Request $request)
    {
        $user = auth()->user()->id;
        // Validate the request
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|integer|exists:users,id',
            'test_id' => 'required|integer|exists:categories,id',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get the validated data
        $data = $validator->validated();

        $picture=new UserTestPicture;
        $picture->user_id=$user;
        $picture->test_id=$data['test_id'];
        if($request->hasFile('picture'))
        {
            $profileImage=$request->picture;
            $profileext=$profileImage->getClientOriginalExtension();

            $newProfileName = rand(0, 9999) . '_' . date('YmdHis') . '.' . $profileext;
            $picture->path=$newProfileName;

            $profileImage->move(public_path('uploads'),$newProfileName);
        }
        

        $picture->save();
       

            return response()->json(['message' => 'Picture uploaded successfully', 'path' => $newProfileName], 201);
        

        return response()->json(['error' => 'Failed to upload picture'], 500);
    }
}

// quizapp.kdsdviser.com