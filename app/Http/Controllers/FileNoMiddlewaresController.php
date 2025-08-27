<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileNoMiddlewaresController extends Controller
{
    //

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
}
