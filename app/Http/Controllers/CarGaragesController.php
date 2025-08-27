<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\StoreCarGarageRequest;
use App\Http\Requests\UpdateCarGarageRequest;
use App\Models\CarGarage;
use App\Models\CarDoc;
use App\Models\CarService;
use App\Models\CarExpense;

use App\Http\Controllers\FilesController;
use Illuminate\Support\Facades\Storage;
use DB;
use Auth;
use File;

class CarGaragesController extends Controller
{
    use FileUploadTrait;
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_garages')->where('created_by', Auth()->user()->id)->count();
        $cargarages = CarGarage::all();
        $cargarages = CarGarage::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/cargarage.index', compact('cargarages', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        /*$carcount = DB::table('car_garages')->where('created_by', Auth::user()->id)->count();

        $relations = [ 'carfueltype' => DB::table('car_fuel_types')->where('created_by', Auth()->user()->id)->pluck('fueltypename', 'id')];
        $relations1 = [ 'carfuelunit' => DB::table('car_fuel_units')->where('created_by', Auth()->user()->id)->pluck('fuelunitname', 'id')];
        $relations2 = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'currencyname')];

            return view('car/cargarage.create', $relations + $relations1 + $relations2);*/

        $carcount = DB::table('car_garages')->where('created_by', Auth::user()->id)->count();
        if($carcount >= 1 AND Auth::user()->userlicense == NULL){
            return view('messages.carallowed');
        }elseif($carcount >= 4 AND Auth::user()->userstate == 'NC' AND Auth::user()->userlicense != NULL){
            return view('messages.carallowed');
        }elseif($carcount >= 8 AND Auth::user()->userstate == 'C' AND Auth::user()->userlicense != NULL){
            return view('messages.carallowed');
        }else{
            $relations = [ 'carfueltype' => DB::table('car_fuel_types')->where('created_by', Auth()->user()->id)->pluck('fueltypename', 'id')];
            $relations1 = [ 'carfuelunit' => DB::table('car_fuel_units')->where('created_by', Auth()->user()->id)->pluck('fuelunitname', 'id')];
            $relations2 = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'currencyname')];
            $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')];

            return view('car/cargarage.create', $relations + $relations1 + $relations2 + $relations3);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarGarageRequest $request)
    {
        //
        //$request = $this->saveFiles($request);

        $validated = request()->validate(
            [
                //'cartankcapacity' => 'required',
                'carpicture' => 'file|mimes:jpg,jpeg,png|max:2048',
                'cardocument' => 'file|mimes:txt,pdf|max:1024',
                //'carpicture' => 'image',
            ]
        );

        //dd($validated);

        $request = new CarGarage;

        $request->carname = Request::get('carname');
        $request->carvin = Request::get('carvin');
        $request->caryear = Request::get('caryear');
        $request->cargarageodometer = Request::get('cargarageodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->carpurchasedate = Request::get('carpurchasedate');
        $request->currency = Request::get('currency');
        $request->carpurchaseprice = Request::get('carpurchaseprice');
        $request->carfueltype = Request::get('carfueltype');
        $request->carfuelunit = Request::get('carfuelunit');
        $request->cartankcapacity = Request::get('cartankcapacity');
        $request->carnote = Request::get('carnote');
        $request->make_default = 'NO';
        $request->created_by = Auth::user()->id;

        $request->save();

        $foldername = Request::get('carvin');
        $vinlen = strlen($foldername);
        $carid = CarGarage::orderBy('id', 'desc')->max('id');
        //dd($foldername);

        /*if (! file_exists(public_path('public/myfiles/uploads/Car') . '/' . $foldername)) {
            mkdir(public_path('public/myfiles/uploads/Car') . '/' . $foldername, 0644);
            mkdir(public_path('public/myfiles/uploads/Car/thumb') . '/' . $foldername, 0644);
        }*/

        $request = new CarDoc;

        $request->carid = $carid;
        $request->car_selection = '1';
        $request->carpath = $foldername;
        $request->created_by = Auth::user()->id;

        $carpicture = request()->file('carpicture');
        $cardocument = request()->file('cardocument');

            if ($carpicture AND $cardocument) {
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $imagePath = request()->file('carpicture')->store($foldername, 'publiclocalcarpath');
                $docPath = request()->file('cardocument')->store($foldername, 'publiclocalcarpath');
                //dd($imagePath);
                $validated ['carpicture'] = $imagePath;
                $validated ['cardocument'] = $docPath;
                $imageName = substr($imagePath, ++$vinlen, 44);
                $docName = substr($docPath, $vinlen, 44);
                //dd($imageName);
                $request->carpicture = $imageName;
                $request->cardocument = $docName;
            }elseif ($carpicture) {
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $imagePath = request()->file('carpicture')->store($foldername, 'publiclocalcarpath');
                //dd($imagePath);
                $validated ['carpicture'] = $imagePath;
                $imageName = substr($imagePath, ++$vinlen, 44);
                //dd($imageName);
                $request->carpicture = $imageName;
            }elseif ($cardocument) {
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $docPath = request()->file('cardocument')->store($foldername, 'publiclocalcarpath');
                //dd($docPath);
                $validated ['cardocument'] = $docPath;
                $docName = substr($docPath, ++$vinlen, 45);
                //dd($docName);
                $request->cardocument = $docName;
            }else{}

        $request->save();

        //$request = $this->saveFiles($request);
        //CarGarage::create($request->all());

        return redirect()->route('cargarage.index')->with('success', __('general.Car_Register_Successfully'));
        //return redirect()->back()->with('success', 'The Car was successfully registered!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $cargarage = CarGarage::findOrFail($id);

        $mycarpath = CarDoc::where('carid', $id)->orderBy('id', 'desc')->value('carpath');
        $carpicture = CarDoc::where('carid', $id)->where('car_selection', 1)->orderBy('id', 'desc')->value('carpicture');
        $picturepath = '../public/myfiles/uploads/Car/' .$mycarpath .'/' .$carpicture;

        $cardocpics = CarDoc::where('carid', $id)->get()->sortByDesc('car_selection');
        //dd($cardocpic);

        $carimgs = Storage::disk('publiclocalcarpath')->files($mycarpath);
        $cardocs = Storage::disk('publiclocalcarpath')->files($mycarpath);
        //dd($cardocs);

        return view('car/cargarage.show', compact('cargarage', 'picturepath', 'cardocs', 'carimgs', 'cardocpics'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $cargarage = CarGarage::findOrFail($id);
        $relations = [ 'carfueltype' => DB::table('car_fuel_types')->where('created_by', Auth()->user()->id)->pluck('fueltypename', 'id')/*->prepend('Please select', ''),*/ ];
        $relations1 = [ 'carfuelunit' => DB::table('car_fuel_units')->where('created_by', Auth()->user()->id)->pluck('fuelunitname', 'id')/*->prepend('Please select', ''),*/ ];
        $relations2 = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'currencyname')/*->prepend('Please select', ''),*/ ];
        $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')];

        return view('car/cargarage.edit', compact('cargarage') + $relations + $relations1 + $relations2 + $relations3);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarGarageRequest $request, string $id)
    {
        //
        $request = CarGarage::findOrFail($id);

        $request->carname = Request::get('carname');
        $request->carvin = Request::get('carvin');
        $request->caryear = Request::get('caryear');
        $request->cargarageodometer = Request::get('cargarageodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->carpurchasedate = Request::get('carpurchasedate');
        $request->currency = Request::get('currency');
        $request->carpurchaseprice = Request::get('carpurchaseprice');
        $request->carfueltype = Request::get('carfueltype');
        $request->carfuelunit = Request::get('carfuelunit');
        $request->cartankcapacity = Request::get('cartankcapacity');
        $request->carnote = Request::get('carnote');
        $request->created_by = Auth::user()->id;
        $created_by = Auth::user()->id;

        $request->save();

        $foldername = Request::get('carvin');
        $vinlen = strlen($foldername);
        $carid = CarGarage::orderBy('id', 'desc')->max('id');
        $carselection = '1';
        //dd($vinlen);

        /*if (! file_exists(public_path('public/myfiles/uploads/Car') . '/' . $foldername)) {
            mkdir(public_path('public/myfiles/uploads/Car') . '/' . $foldername, 0644);
            mkdir(public_path('public/myfiles/uploads/Car/thumb') . '/' . $foldername, 0644);
        }*/        

        $carpicture = request()->file('carpicture');
        $cardocument = request()->file('cardocument');
        //dd($cardocument);

            if ($carpicture AND $cardocument) {
                $validated = request()->validate(
                    [
                        'carpicture' => 'file|mimes:jpg,jpeg,png|max:2048',
                        'cardocument' => 'file|mimes:txt,pdf|max:1024',
                    ]
                );
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $imagePath = request()->file('carpicture')->store($foldername, 'publiclocalcarpath');
                $docPath = request()->file('cardocument')->store($foldername, 'publiclocalcarpath');
                //dd($imagePath);
                $validated ['carpicture'] = $imagePath;
                $validated ['cardocument'] = $docPath;
                $imageName = substr($imagePath, ++$vinlen, 44);
                $docName = substr($docPath, $vinlen, 44);
                //dd($imageName);
                $carpicture1 = $imageName;
                $cardocument1 = $docName;
                DB::table('car_docs')->where('carid', $id)->update(['car_selection' => '0']); // We use car_selection to make it as default. If is 1 then is showed as preview on cargarage SHOW page
                DB::insert('INSERT INTO car_docs (carid, car_selection, carpath, carpicture, cardocument, created_by) VALUES (?, ?, ?, ?, ?, ?)', array($id, $carselection, $foldername, $carpicture1, $cardocument1, $created_by));
            }elseif ($carpicture) {
                $validated = request()->validate(
                    [
                        'carpicture' => 'file|mimes:jpg,jpeg,png|max:2048',
                    ]
                );
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $imagePath = request()->file('carpicture')->store($foldername, 'publiclocalcarpath');
                //dd($imagePath);
                $validated ['carpicture'] = $imagePath;
                $imageName = substr($imagePath, ++$vinlen, 44);
                //dd($imageName);
                $carpicture1 = $imageName;
                DB::table('car_docs')->where('carid', $id)->update(['car_selection' => '0']); // We use car_selection to make it as default. If is 1 then is showed as preview on cargarage SHOW page
                DB::insert('INSERT INTO car_docs (carid, car_selection, carpath, carpicture, created_by) VALUES (?, ?, ?, ?, ?)', array($id, $carselection, $foldername, $carpicture1, $created_by));
            }elseif ($cardocument) {
                $validated = request()->validate(
                    [
                        'cardocument' => 'file|mimes:txt,pdf|max:1024',
                    ]
                );
                $folderPath=public_path('/public/myfiles/uploads/Car/' . $foldername);
                $docPath = request()->file('cardocument')->store($foldername, 'publiclocalcarpath');
                //dd($docPath);
                $validated ['cardocument'] = $docPath;
                $docName = substr($docPath, ++$vinlen, 45);
                //dd($docName);
                $cardocument1 = $docName;
                DB::insert('INSERT INTO car_docs (carid, carpath, cardocument, created_by) VALUES (?, ?, ?, ?)', array($id, $foldername, $cardocument1, $created_by));
            }else{}

        return redirect()->route('cargarage.index')->with('success', __('general.Car_Updated_Successfully'));
        //return redirect()->back()->with('success', "The Car was updated with success.");
    }

    /**
     * Make the Car as Default.
     */
    public function makeDefault(Request $request, string $id)
    {
        $userId = auth()->id();

        $cargarage = CarGarage::findOrFail($id);

        // Check ownership
        if ((int)$cargarage->created_by !== (int)$userId) {
            abort(403, 'Unauthorized action.');
        }

        // Reset all user's garages to NO
        CarGarage::where('created_by', $userId)->update(['make_default' => 'NO']);

        // Set selected one to YES
        CarGarage::where('id', $id)->update(['make_default' => 'YES']);

        return redirect()->route('cargarage.index')->with('success', __('general.Made_Default'));
    }

    /**
     * Make the Car as Default.
     */
    public function dragDefault(Request $request, string $carid, string $docid)
    {
        $userId = auth()->id();

        //dd($docid);

        // Optionally check that this doc belongs to a car owned by the user
        $doc = CarDoc::where('id', $docid)->where('carid', $carid)->firstOrFail();

        // Reset all car_selection for that car to 0
        CarDoc::where('carid', $carid)->update(['car_selection' => '0']);

        // Set dragged CarDoc to default
        CarDoc::where('id', $docid)->update(['car_selection' => '1']);

        // Set this one as selected
        /*$doc->car_selection = 1;
        $doc->save();*/

        /*return response()->json([
            'status' => 'success',
            'message' => 'CarDoc set as default.'
        ]);*/

        return redirect()->route('cargarage.index')->with('success', __('general.Made_Default'));
    }

    public function copyCar($id)
    {
        // Find the cargarage
        $cargarage = CarGarage::findOrFail($id);
        //dd($cargarage->cargarage_name);

        // Create a duplicate
        //$newcargarage = $cargarages->replicate();
        //$newcargarage->save();

        // Create a duplicate
        $maxid = Cargarage::orderBy('id', 'desc')->max('id');
        $carname = $cargarage->carname . '_copied' . $maxid;
        $cargarage_code = $cargarage->cargarage_code . '_copied' . $maxid;
        $carvin = $cargarage->carvin . '_copied' . $maxid;
        $created_by = auth()->id();

        Cargarage::create([
            'carname' => $carname,
            'cargarage_code' => $cargarage_code,
            'caryear' => $cargarage->caryear,
            'carvin' => $carvin,
            'cargarageodometer' => $cargarage->cargarageodometer,
            'carodometertype' => $cargarage->carodometertype,
            'carpurchasedate' => $cargarage->carpurchasedate,
            'currency' => $cargarage->currency,
            'carpurchaseprice' => $cargarage->carpurchaseprice,
            'carfueltype' => $cargarage->carfueltype,
            'carfuelunit' => $cargarage->carfuelunit,
            'cartankcapacity' => $cargarage->cartankcapacity,
            'carnote' => $cargarage->carnote,
            'make_default' => 'NO',
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('cargarage.index')->with('success', __('general.Record_Copied'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $request = CarGarage::findOrFail($id);
        $cardoc = CarDoc::where('carid', $id)->first();

        if ($cardoc) {
            $folderPath = public_path('/public/myfiles/uploads/Car/' . $cardoc->carpath);

            if (File::exists($folderPath)) {
                File::deleteDirectory($folderPath);
            }
        }

        // List all related models to delete by carid
        $relatedModels = [
            CarDoc::class,
            CarExpense::class,
            CarService::class,
        ];

        // Delete all related records in bulk
        foreach ($relatedModels as $model) {
            $model::where('carid', $id)->delete();
        }

        // Delete the car
        $request->delete();

        return redirect()->route('cargarage.index')->with('success', __('general.Deleted_Successfully'));
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarGarage::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
