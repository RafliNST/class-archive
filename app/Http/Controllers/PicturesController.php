<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadPictureRequest;
use App\Http\Resources\PictureResource;
use App\Models\Pictures;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PicturesController extends Controller
{
    public function UploadPicture(UploadPictureRequest $request)
    {
        $file = $request->file('image');

        $tinyPng = Http::withBasicAuth('api', config('services.tinypng.key'))
            ->withBody(
                file_get_contents($file->getRealPath()),
                $request->file('image')->getMimeType()
            )
            ->post('https://api.tinify.com/shrink');
        
        $response = $tinyPng->json();

        $urlPath = $response['output']['url'];

        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $filePath = Storage::disk('public')
            ->put($filename, Http::get($urlPath)->body());
        // $filePath = $response['output']['url']->storeAs('pictures', $filename, 'public');

        $data = Pictures::create([
            'uploader_id' => Auth::user()->id,
            'file_path' => $filePath,
        ]);

        return (new PictureResource($data))->response()->setStatusCode(201);
    }
}
