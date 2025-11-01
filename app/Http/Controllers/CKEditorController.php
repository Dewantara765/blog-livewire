<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CKEditorController extends Controller
{
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',  // Validate image file
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => ['message' => 'Invalid file.']], 400);
        }
        $file = $request->file('upload');
        $path = $file->store('uploads', 'public'); 
         // Store in storage/app/public/uploads
        return response()->json([
            'uploaded' => true,
            'url' => asset('storage/' . $path),  // Return public URL
        ]);
    }
}
