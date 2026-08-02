<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserPaperProgress;
use Illuminate\Support\Facades\DB;

class SubmittedPapersController extends Controller
{
    
    public function index()
    {
        $papers = DB::table('category_user')
                    ->join('users', 'category_user.user_id', '=', 'users.id')
                    ->join('categories', 'category_user.category_id', '=', 'categories.id')
                    ->select('category_user.*', 'users.name as user_name', 'categories.name as category_name')
                    ->get();

        return view('admin.submittedPapers.index', compact('papers'));
    }


    public function destroy($id)
    {
        DB::table('category_user')->where('id',$id)->delete();
        // $pictures->delete();

        return redirect()->route('admin.papers.index');

    }

    public function massDestroy()
    {
        DB::table('category_user')->whereIn('id', request('ids'))->delete();
        return response()->noContent();
    }
}
