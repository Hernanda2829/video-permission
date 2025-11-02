<?php

namespace App\Http\Controllers;

use App\Models\VideoRequest;
use Illuminate\Http\Request;

class VideoRequestController extends Controller
{
    public function index()
    {
        $requests = VideoRequest::with(['user', 'video'])->latest()->get();
        return view('admin.requests.index', compact('requests'));
    }

    public function approve($id)
    {
        $req = VideoRequest::findOrFail($id);
        $req->status = 'approved';
        $req->save();

        return back()->with('success', 'Request approved');
    }

    public function deny($id)
    {
        $req = VideoRequest::findOrFail($id);
        $req->status = 'denied';
        $req->save();

        return back()->with('success', 'Request denied');
    }
}
