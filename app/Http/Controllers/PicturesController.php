<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadPictureRequest;
use App\Http\Resources\PictureResource;
use App\Models\Pictures;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PicturesController extends Controller
{
    public function UploadPicture(UploadPictureRequest $request)
    {
        $file = $request->file('image');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('pictures', $filename, 'public');

        $data = Pictures::create([
            'uploader_id' => Auth::user()->id,
            'file_path' => $filePath,
        ]);

        return (new PictureResource($data))->response()->setStatusCode(201);
    }
}
