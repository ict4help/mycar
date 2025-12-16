<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait FileUploadTrait
{

    /**
     * File upload trait used in controllers to upload files
     */
    public function saveFiles(Request $request)
    {
        $validated = request()->validate(
            [
                //'cartankcapacity' => 'required',
                'carpicture' => 'file|mimes:jpg,jpeg,png,gif|max:1024',
                'cardocument' => 'file|mimes:txt,pdf,png,gif|max:1024',
                //'carpicture' => 'image',
            ]
        );

        //dd($validated);

        $foldername = Request::get('carvin');
        $vinlen = strlen($foldername);
        //dd($vinlen);

        if (! file_exists(public_path('myfiles/uploads/Car') . '/' . $foldername)) {
            mkdir(public_path('myfiles/uploads/Car') . '/' . $foldername, 0644);
            mkdir(public_path('myfiles/uploads/Car/thumb') . '/' . $foldername, 0644);
        }

        if($request->carpicture OR $request->cardocument) {
            $imagePath = request()->file('carpicture')->store($foldername, 'public');
            $docPath = request()->file('cardocument')->store($foldername, 'public');
            //dd($docPath);
            $imageName = substr($imagePath, ++$vinlen, 40);
            $docName = substr($docPath, $vinlen, 40);
            //dd($imageName);
            $validated ['carpicture'] = $imagePath;
            $validated ['cardocument'] = $docPath;

            //$file = request()->file('carpicture');
            //$file->move('public', $request->carpicture);

            //Storage::disk('public')->delete('carpicture');

        }
    }
}