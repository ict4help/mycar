<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Traits\FileUploadTrait;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Http\Requests\StoreCarGarageRequest;
use App\Http\Requests\UpdateCarGarageRequest;
use App\Models\CarGarage;
use App\Models\CarDoc;
use App\Models\CarPic;
use App\Models\CarService;
use App\Models\CarExpense;
use App\Models\CarShop;
use App\Models\CarExpenseType;
use App\Models\CarOdometerType;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use App\Models\CarCurrencyType;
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
        $count = CarGarage::mine()->count();
        $cargarages = CarGarage::mine()->orderBy('id', 'desc')->get();
        $cargaragedefault = CarGarage::mine()->where('make_default', 'YES')->first();
        $userCarsCount = CarGarage::mine()->count();
        // dd($userCarsCount);

        return view('car/cargarage.index', compact('count', 'cargarages', 'cargaragedefault', 'userCarsCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $carcount = CarGarage::mine()->count();
        $carfueltypes = CarFuelType::mine()->orderBy('name', 'asc')->get();
        $carfuelunits = CarFuelUnit::mine()->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::mine()->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::mine()->orderBy('name', 'asc')->get();

        return view('car/cargarage.create', compact('carfueltypes', 'carfuelunits', 'currencies', 'carodometertypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //$request = $this->saveFiles($request);

        $validated = request()->validate(
            [
                //'cartankcapacity' => 'required',
                // 'carpicture' => 'file|mimes:jpg,jpeg,png|max:2048',
                'cardocument' => 'file|mimes:txt,jpg,jpeg,png,pdf|max:1024',
                //'carpicture' => 'image',
            ]
        );

        //dd($validated);

        $request = new CarGarage;

        $request->name = Request::get('name');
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
        $request->updated_by = Auth::user()->id;
        // dd($request->carfueltype);

        $request->save();

        // We create automatically a record in ExpensesType to be used in Expenses-Create Menu and for comsum calculation in Dashboard. This data recorded in CarGarage are the default and used as references in other Menues and should be visible in other tables too.
        $carfueltypename = CarFuelType::where('id', $request->carfueltype)->value('name');
        $carexpensestypename = CarExpenseType::where('name', $carfueltypename)->where('created_by', Auth::user()->id)->value('name');
        // dd($carexpensestypename);

        if ($carexpensestypename) {
            // We don't add record since already exist
        }else{
            CarExpenseType::create([
                'fueltypecode' => $request->carfueltype,
                'name' => $carfueltypename,
                'created_by' => Auth::user()->id,
            ]);
        }

        $foldername = Request::get('carvin');
        $vinlen = strlen($foldername);
        $carid = CarGarage::orderBy('id', 'desc')->max('id');
        //dd($foldername);

        /*if (! file_exists(public_path('myfiles/uploads/Car') . '/' . $foldername)) {
            mkdir(public_path('myfiles/uploads/Car') . '/' . $foldername, 0644);
            mkdir(public_path('myfiles/uploads/Car/thumb') . '/' . $foldername, 0644);
        }*/

        /*Insert Car picture*/
        $request = new CarPic;
        $request->carid = $carid;
        $request->car_selection = '1';
        $request->carpath = $foldername;
        $request->created_by = Auth::user()->id;
        $carpicture = request()->file('carpicture');

        if ($carpicture) {
            /*$imagePath = request()->file('carpicture')->store($foldername, 'public');
            //dd($imagePath);
            $validated ['carpicture'] = $imagePath;
            $imageName = substr($imagePath, ++$vinlen, 44);
            //dd($imageName);
            $request->carpicture = $imageName;*/

            $folder = 'uploads/Car/' . $foldername;

            // Generate unique filename once
            $imageName = uniqid() . '.' . $carpicture->getClientOriginalExtension();

            // Save Original
            // Storage::disk('public')->putFileAs($folder,$carpicture,$imageName);

            // Save Original but with ratio
            $managerBig = new ImageManager(new Driver());
            $imageBig = $managerBig->read($carpicture);
            // Get original size
            $width = $imageBig->width();
            $height = $imageBig->height();

            // Apply 30% ratio
            // $newWidth = (int) ($width * 0.7);
            // $newHeight = (int) ($height * 0.7);

            // Resize using calculated values
            // $imageBig->resize($newWidth, $newHeight);
            $imageBig->resize(512, 256);
            Storage::disk('public')->put($folder .'/' . $imageName,(string) $imageBig->encode());

            // Save in DB
            $request->carpicture = $imageName;
        }
        $request->save();

        /*Insert Car document*/
        $request = new CarDoc;
        $request->carid = $carid;
        $request->carpath = $foldername;
        $request->created_by = Auth::user()->id;
        $cardocument = request()->file('cardocument');
        if ($cardocument) {
            /*$docPath = request()->file('cardocument')->store($foldername, 'public');
            //dd($imagePath);
            $validated ['cardocument'] = $docPath;
            $docName = substr($docPath, $vinlen, 44);
            $request->cardocument = $docName;*/

            $folder = 'uploads/Car/' . $foldername;

            // Generate unique filename
            $fileName = uniqid() . '.' . $cardocument->getClientOriginalExtension();

            // $cardocument = $cardocument->store($folder, 'public');
            Storage::disk('public')->putFileAs($folder, $cardocument, $fileName);

            $request->cardocument = $fileName;
        }
        $request->save();

        return redirect()->route('cargarage.index')->with('success', __('general.Car_Register_Successfully'));
        //return redirect()->back()->with('success', 'The Car was successfully registered!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $cargarage = CarGarage::mine()->findOrFail($id);

        $mycarpath = CarPic::where('carid', $id)->orderBy('id', 'desc')->value('carpath');
        $carpicture = CarPic::where('carid', $id)->where('car_selection', 1)->orderBy('id', 'desc')->value('carpicture');     
        $carpics = CarPic::where('carid', $id)->get()->sortByDesc('car_selection');
        $cardocs = CarDoc::where('carid', $id)->orderBy('id', 'desc')->get();
        // dd($cardocs);

        return view('car/cargarage.show', compact('cargarage', 'carpicture', 'carpics', 'cardocs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $cargarage = CarGarage::mine()->findOrFail($id);
        $carfueltypes = CarFuelType::mine()->orderBy('name', 'asc')->get();
        $carfuelunits = CarFuelUnit::mine()->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::mine()->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::mine()->orderBy('name', 'asc')->get();

        return view('car/cargarage.edit', compact('cargarage', 'carfueltypes', 'carfuelunits', 'currencies', 'carodometertypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validated = request()->validate(
            [
                //'cartankcapacity' => 'required',
                'carpicture' => 'file|mimes:jpg,jpeg,png|max:2048',
                'cardocument' => 'file|mimes:txt,jpg,jpeg,png,pdf|max:1024',
                //'carpicture' => 'image',
            ]
        );

        $request = CarGarage::mine()->findOrFail($id);

        $request->name = Request::get('name');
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
        $request->updated_by = Auth::user()->id;
        $created_by = Auth::user()->id;
        // dd($request->carfueltype);

        $request->save();

        // We create automatically a record in ExpensesType to be used in Expenses-Create Menu and for comsum calculation in Dashboard. This data recorded in CarGarage are the default and used as references in other Menues and should be visible in other tables too.
        $carfueltypename = CarFuelType::where('id', $request->carfueltype)->value('name');
        $carexpensestypename = CarExpenseType::where('name', $carfueltypename)->where('created_by', Auth::user()->id)->value('name');
        // dd($request->carfueltype);

        if ($carexpensestypename) {
            // We don't add record since already exist
        }else{
            CarExpenseType::create([
                'fueltypecode' => $request->carfueltype,
                'name' => $carfueltypename,
                'created_by' => Auth::user()->id,
            ]);
        }

        $foldername = Request::get('carvin');
        $vinlen = strlen($foldername);
        $carid = CarGarage::orderBy('id', 'desc')->max('id');
        $carselection = '1';
        //dd($vinlen);

        /*if (! file_exists(public_path('myfiles/uploads/Car') . '/' . $foldername)) {
            mkdir(public_path('myfiles/uploads/Car') . '/' . $foldername, 0644);
            mkdir(public_path('myfiles/uploads/Car/thumb') . '/' . $foldername, 0644);
        }*/        

        $carpicture = request()->file('carpicture');
        $cardocument = request()->file('cardocument');
        //dd($cardocument);

        if ($carpicture) {
            /*$imagePath = request()->file('carpicture')->store($foldername, 'public');
            //dd($imagePath);
            $validated ['carpicture'] = $imagePath;
            $imageName = substr($imagePath, ++$vinlen, 44);
            //dd($imageName);
            $carpicture1 = $imageName;*/

            $folder = 'uploads/Car/' . $foldername;

            // Generate unique filename once
            $imageName = uniqid() . '.' . $carpicture->getClientOriginalExtension();

            // Save Original
            // Storage::disk('public')->putFileAs($folder,$carpicture,$imageName);

            // Save Original but with ratio
            $managerBig = new ImageManager(new Driver());
            $imageBig = $managerBig->read($carpicture);
            // Get original size
            $width = $imageBig->width();
            $height = $imageBig->height();

            // $imageBig->resize(512, 512);
            // Apply 30% ratio
            $newWidth = (int) ($width * 0.7);
            $newHeight = (int) ($height * 0.7);

            // Resize using calculated values
            $imageBig->resize($newWidth, $newHeight);
            Storage::disk('public')->put($folder .'/' . $imageName,(string) $imageBig->encode());

            CarPic::where('carid', $id)->update(['car_selection' => '0']); // We use car_selection to make it as default. If is 1 then is showed as preview on cargarage SHOW page
            DB::insert('INSERT INTO car_pics (carid, car_selection, carpath, carpicture, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?)', array($id, $carselection, $foldername, $imageName, $created_by, now()));
        }

        if ($cardocument) {
            /*$docPath = request()->file('cardocument')->store($foldername, 'public');
            //dd($docPath);
            $validated ['cardocument'] = $docPath;
            $docName = substr($docPath, ++$vinlen, 44);
            $cardocument1 = $docName;*/

            $folder = 'uploads/Car/' . $foldername;

            // Generate unique filename
            $fileName = uniqid() . '.' . $cardocument->getClientOriginalExtension();

            // $cardocument = $cardocument->store($folder, 'public');
            Storage::disk('public')->putFileAs($folder, $cardocument, $fileName);


            DB::insert('INSERT INTO car_docs (carid, carpath, cardocument, created_by, created_at) VALUES (?, ?, ?, ?, ?)', array($id, $foldername, $fileName, $created_by, now()));
        }

        return redirect()->route('cargarage.index')->with('success', __('general.Car_Updated_Successfully'));
        //return redirect()->back()->with('success', "The Car was updated with success.");
    }

    /**
     * Make the Car as Default.
     */
    public function makeDefault(Request $request, string $id)
    {
        $userId = auth()->id();

        $cargarage = CarGarage::mine()->findOrFail($id);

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
        // dd($docid);

        // Optionally check that this pic belongs to a car owned by the user
        $pic = CarPic::where('id', $docid)->where('carid', $carid)->firstOrFail();

        // Reset all car_selection for that car to 0
        CarPic::where('carid', $carid)->update(['car_selection' => '0']);

        // Set dragged CarPic to default
        CarPic::where('id', $docid)->update(['car_selection' => '1']);

        return redirect()->route('cargarage.index')->with('success', __('general.Made_Default'));
    }

    public function copyCar($id)
    {
        // Find the cargarage
        $cargarage = CarGarage::mine()->findOrFail($id);
        //dd($cargarage->cargarage_name);

        // Create a duplicate
        //$newcargarage = $cargarages->replicate();
        //$newcargarage->save();

        // Create a duplicate
        $maxid = CarGarage::orderBy('id', 'desc')->max('id');
        $carname = $cargarage->name . '_copied' . $maxid;
        $cargarage_code = $cargarage->cargarage_code . '_copied' . $maxid;
        $carvin = $cargarage->carvin . '_copied' . $maxid;
        $created_by = auth()->id();

        CarGarage::create([
            'name' => $carname,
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

        /*CarPic::create(['carid' => $id, 'car_selection' => '1', 'carpath' => $carvin, 'carpicture' => '', 'created_by' => $created_by]);
        CarDoc::create(['carid' => $id, 'carpath' => $carvin, 'cardocument' => '', 'created_by' => $created_by]);*/

        return redirect()->route('cargarage.index')->with('success', __('general.Record_Copied'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $request = CarGarage::mine()->findOrFail($id);
        $carpic = CarPic::where('carid', $id)->first();
        $cardoc = CarDoc::where('carid', $id)->first();

        if ($carpic) {
            // $folderPath = public_path('/myfiles/uploads/Car/' . $carpic->carpath);
            $folderPath = Storage::disk('public')->path('uploads/Car/' . $carpic->carpath);

            if (File::exists($folderPath)) {
                File::deleteDirectory($folderPath);
            }
        }

        if ($cardoc) {
            // $folderPath = public_path('/myfiles/uploads/Car/' . $cardoc->carpath);
            $folderPath = Storage::disk('public')->path('uploads/Car/' . $cardoc->carpath);

            if (File::exists($folderPath)) {
                File::deleteDirectory($folderPath);
            }
        }

        // List all related models to delete by carid
        $relatedModels = [
            CarPic::class,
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
        /*if (Request::get('ids')) {
            $entries = CarGarage::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function cargarageOdometerTypeStore(Request $request)
    {
        //
        $name = Request::get('name');
        $createdby = Auth::user()->id;

        CarOdometerType::orderBy('id', 'desc')->insert(['name' => $name, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function cargarageFuelType(Request $request)
    {
        //
        $name = Request::get('name');
        $createdby = Auth::user()->id;

        CarFuelType::orderBy('id', 'desc')->insert(['name' => $name, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function cargarageFuelUnit(Request $request)
    {
        //
        $name = Request::get('name');
        $createdby = Auth::user()->id;

        CarFuelUnit::orderBy('id', 'desc')->insert(['name' => $name, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function cargarageCurrencyType(Request $request)
    {
        //
        $symbol = Request::get('symbol');
        $name = Request::get('name');
        $createdby = Auth::user()->id;

        CarCurrencyType::orderBy('id', 'desc')->insert(['symbol' => $symbol, 'name' => $name, 'created_by' => $createdby]);

        return back();
        /*return redirect()->route('item.create');*/
    }

    public function deleteCarDoc($id)
    {
        $doc = CarDoc::where('id', $id)
            ->where('created_by', Auth::id())
            ->firstOrFail();

        $filename = basename($doc->cardocument);

        // $path = './public/myfiles/uploads/Car/' . $doc->carpath . '/' . $filename;
        $path = Storage::disk('public')->path('uploads/Car/' . $doc->carpath . '/' . $filename);

        // delete file
        if (file_exists($path)) {
            unlink($path);
        }

        // delete DB record
        $doc->delete();

        return back()->with('success', __('general.Deleted_Successfully'));
    }

    public function deleteCarPic($id)
    {
        $pic = CarPic::where('id', $id)
            ->where('created_by', Auth::id())
            ->firstOrFail();        

        $filename = basename($pic->carpicture);
        // $path = './public/myfiles/uploads/Car/' . $pic->carpath . '/' . $filename;
        $path = Storage::disk('public')->path('uploads/Car/' . $pic->carpath . '/' . $filename);
        // dd($path);

        if ($pic->car_selection == 1) {
            return back()->with('error', __('general.Deleted_Car_Default_Prohibited'));
        }

        // Delete file from storage
        if (file_exists($path)) {
            unlink($path);
        }

        // Delete DB record
        $pic->delete();

        return back()->with('success', __('general.Deleted_Successfully'));
    }
}
