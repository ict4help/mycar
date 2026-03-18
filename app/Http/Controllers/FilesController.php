<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\CarDoc;
use App\Models\CarPic;
use File;
use DB;
use Auth;
use Response;

class FilesController extends Controller
{
    //
    /*public function __construct()
        {
            $this->middleware('auth');
        }*/

    public function getCar($any)
    {
        // $fullPath = base_path("public/myfiles/uploads/Car/{$any}");
        $fullPath = Storage::disk('publiclocalcarpath')->path($any);

        if (!File::exists($fullPath)) {
            abort(404, 'File not found.');
        }

        // Adding browser caching will make your images load much faster, since the browser won’t re-download them on every request.
        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=604800',
            'Expires'       => gmdate('D, d M Y H:i:s \G\M\T', time() + 604800),
        ]);
    }

    public static function getLogo($filename) {

        // $path = './public/myfiles/uploads/logo/' .$filename;
        $path = Storage::disk('publiclocallogopath')->path($filename);
        //dd($path);

        if (!file_exists($path)) {
            abort(404, 'Logo not found.');
        }

        return response()->file($path);

        // readfile($path);

    }

    public static function getIcon($filename) {

        // $path = './public/myfiles/uploads/icons/' .$filename;
        $path = Storage::disk('publiclocaliconspath')->path($filename);
        //dd($path);

        if (!file_exists($path)) {
            abort(404, 'Icon not found.');
        }

        return response()->file($path);

        // readfile($path);

    }

    public static function getImagesBackground($filename) {

        // $path = './public/myfiles/uploads/logo/' .$filename;
        $path = Storage::disk('publiclocallogopath')->path($filename);
        //dd($path);

        if (!file_exists($path)) {
            abort(404, 'Logo not found.');
        }

        return response()->file($path);

        // readfile($path);

    }

    public static function getCarImage($filename) {

        $mycarimagepath = CarPic::where('created_by', Auth()->user()->id)->where('carpicture', $filename)->orderBy('id', 'desc')->value('carpath');
        //dd($mycarpicturepath);
        // $path = './public/myfiles/uploads/Car/' .$mycarimagepath .'/' .$filename;
        $path = Storage::disk('publiclocalcarpath')->path($mycarimagepath .'/' .$filename);
        //dd($path);

        //readfile($path); //this shows the pdf file encoded
        return response()->file($path);
        // return Response::download($path); //this download the file

    }

    public function getCarDoc($filename) {

        $mycardocpath = CarDoc::where('created_by', Auth()->user()->id)->where('cardocument', $filename)->orderBy('id', 'desc')->value('carpath');
        //dd($filename);
        // $path = './public/myfiles/uploads/Car/' .$mycardocpath .'/' .$filename;
        $path = Storage::disk('publiclocalcarpath')->path($mycardocpath .'/' .$filename);
        //dd($path);

        //readfile($path);
        return response()->file($path);
        // return Response::download($path); //this shows and downloads the pdf file

    }
}