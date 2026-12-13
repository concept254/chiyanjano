<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Uploads a picture to be placed inside page text. */
class UploadController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072']]);

        $file = $request->file('image');
        $name = Str::random(24).'.'.$file->guessExtension();
        $file->move(public_path('uploads/content'), $name);
        ActivityLog::record('image_uploaded', "Uploaded a content image: {$name}");

        return response()->json(['url' => '/uploads/content/'.$name]);
    }
}
