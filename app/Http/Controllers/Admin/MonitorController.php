<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserTestPicture;
use Illuminate\Support\Facades\DB;

class MonitorController extends Controller
{
    public function index()
    {
        $options=UserTestPicture::get();
        return view('admin.monitor.index',compact('options'));

    }

    public function show($id)
    {
        $pictures=UserTestPicture::where('id',$id)->first();
        return view('admin.monitor.show',compact('pictures'));


    }

    public function destroy($id)
    {
        $pictures=UserTestPicture::where('id',$id)->first();
        $pictures->delete();

        return redirect()->route('admin.papers.index');

    }

    public function massDestroy()
    {
        UserTestPicture::whereIn('id', request('ids'))->delete();

        return response()->noContent();
    }

    public function edit($id)
    {
        $pictures=UserTestPicture::where('id',$id)->first();
        return view('admin.monitor.edit',compact('pictures'));

    }
}
