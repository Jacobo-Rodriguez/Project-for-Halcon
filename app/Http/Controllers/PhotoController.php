<?php

namespace App\Http\Controllers;

use App\Models\PhotoEvidence;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function store(Request $request)
    {
        // Basic validation
        $request->validate([
            'photo' => 'required|image|max:2048',
            'type' => 'required'
        ]);

        // Role protection
        if (auth()->user()->role_id != 4) {
            return back()->with('error', 'Unauthorized: Only Route personnel can upload photos.');
        }

        $path = $request->file('photo')->store('photos', 'public');

        PhotoEvidence::create([
            'order_id' => $request->order_id,
            'type' => $request->type,
            'file_path' => $path
        ]);

        return back()->with('success', 'Evidence uploaded successfully!');
    }
}