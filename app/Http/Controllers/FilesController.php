<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarDoc;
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

    public static function getLogo($filename) {

        $path = './public/myfiles/uploads/logo/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getIcon($filename) {

        $path = './public/myfiles/uploads/icons/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getImagesBackground($filename) {

        $path = './public/myfiles/uploads/images/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getCarImage($filename) {

        $mycarimagepath = CarDoc::where('created_by', Auth()->user()->id)->where('carpicture', $filename)->orderBy('id', 'desc')->value('carpath');
        //dd($mycarpicturepath);
        $path = './public/myfiles/uploads/Car/' .$mycarimagepath .'/' .$filename;
        //dd($path);

        //readfile($path); //this shows the pdf file encoded
        return Response::download($path); //this download the file

    }

    public function getCarDoc($filename) {

        $mycardocpath = CarDoc::where('created_by', Auth()->user()->id)->where('cardocument', $filename)->orderBy('id', 'desc')->value('carpath');
        //dd($filename);
        $path = './public/myfiles/uploads/Car/' .$mycardocpath .'/' .$filename;
        //dd($path);

        //readfile($path);
        return Response::download($path); //this shows and downloads the pdf file

    }
}