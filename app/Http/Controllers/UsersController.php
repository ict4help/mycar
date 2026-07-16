<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use App\Models\CarDoc;
use App\Models\CarGarage;
use App\Models\CarService;
use App\Models\CarServiceType;
use App\Models\CarExpense;
use App\Models\CarExpenseType;
use App\Models\CarOdometerType;
use App\Models\CarCurrencyType;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use App\Models\CarShop;
use App\Models\CarLocation;
use App\Models\User;
use DB;
use Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make(Request::all(), [
            'email' => ['string', 'lowercase', 'email', 'max:45', 'unique:' . User::class],
            'password' => ['confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $user = new User;

        $user->name        = Request::get('name');
        $user->email       = Request::get('email');
        $user->status   = Request::get('status');
        $user->role        = Request::get('role');
        $user->language    = Request::get('language');
        $user->password    = Hash::make(Request::get('password'));
        $user->created_by  = Auth::user()->id;
        $user->updated_by  = Auth::user()->id;

        $user->save();

        return redirect()->back()->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $user = User::findOrFail($id);

        // We avoid deleting the default accounts
        if ($user->email === 'admin@admin.com' || $user->email === 'user@admin.com') {
            abort(403, 'You cannot edit the main admin account.');
        }
        
        return view('user.edit', compact('user'));
    }

    public function editModal(string $id)
    {
        //
        $user = User::findOrFail($id);

        // We avoid deleting the default accounts
        if ($user->email === 'admin@admin.com' || $user->email === 'user@admin.com') {
            abort(403, 'You cannot edit the main admin account.');
        }
        
        return view('settings.user_modal', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $passwordcheck = Request::get('password');
        $passwordconfirmcheck = Request::get('password_confirmation');
        $emailcheck = Request::get('email');
        //dd($passwordcheck);

        Request::validate([
            'email' => ['string', 'lowercase', 'email', 'max:45', 'unique:' . User::class],
            // 'password' => ['required', Password::defaults()],
        ]);

        /*if (Request::get('email') === 'admin@admin.com' OR Request::get('email') === 'user@admin.com') {

            return redirect()->back()->with('error', __('general.Delete_Denied'));

        }*/

        if($passwordcheck !== $passwordconfirmcheck) {
            return redirect()->back()->with('error', __('general.Password_Does_Not_Match'));
        }

        if (!$passwordcheck AND !$passwordconfirmcheck) {
            $request = User::where('id', $id)->update([
                'role' => Request::get('role'),
                'name' => Request::get('name'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'language' => Request::get('language'),
                'updated_by' => Auth::user()->id,
            ]);

            return redirect()->back()->with('success', __('general.Updated_Successfully'));

        }elseif(!$passwordcheck OR !$passwordconfirmcheck) {
            return redirect()->back()->with('error', __('general.Password_And_Confirm_Required'));
        }elseif($passwordcheck !== $passwordconfirmcheck) {
            return redirect()->back()->with('error', __('general.Password_Does_Not_Match'));
        }else{
            Request::validate([
                'password' => ['required', Password::defaults()],
            ]);
            $request = User::where('id', $id)->update([
                'role' => Request::get('role'),
                'name' => Request::get('name'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'language' => Request::get('language'),
                'password' => Hash::make(Request::get('password')),
                'updated_by' => Auth::user()->id,
            ]);

            return redirect()->back()->with('success', __('general.Updated_Successfully'));
        }
    }

    public function destroy(Request $request, string $id)
    {
        //
        $request = User::findOrFail($id);

        if (Auth::user()->role === 'Admin') { // Only Admins Role can Delete

            if (Auth::user()->id === $request->id OR $request->email === 'admin@admin.com' OR $request->email === 'user@admin.com') {

                return redirect()->back()->with('error', __('general.Delete_Denied')); // We protect Admins and Admin & User default accounts from deleting their own account and the default ones from Settings Area. The Admins Role accounts can be deleted from Settings-User Menu by an Admin. The default can't be deleted, because are as backup for deletetion disaster purpose and for maintenance by an IT Support or Developer. Ofcourse the default passwords accounts must be changed by the app owner for security reason. One Admin can't delete his account, but other Admin can do. So, all the time at least one Admin account will be active.

            }else {
                // Get the CarDoc of the user safely
                $cardoc = CarDoc::where('created_by', $id)->first();

                if ($cardoc) {
                    $folderPath = public_path('/myfiles/uploads/Car/' . $cardoc->carpath);

                    if (File::exists($folderPath)) {
                        File::deleteDirectory($folderPath);
                    }
                }

                // List all related models to delete by created_by user id
                $relatedModels = [
                    CarGarage::class,
                    CarFuelType::class,
                    CarFuelUnit::class,
                    CarLocation::class,
                    CarOdometerType::class,
                    CarService::class,
                    CarServiceType::class,
                    CarExpense::class,
                    CarExpenseType::class,
                    CarShop::class,
                    CarCurrencyType::class,
                ];

                // Delete all related records in bulk
                foreach ($relatedModels as $model) {
                    $model::where('created_by', $id)->delete();
                }

                // Delete the user
                $request->delete();

                return redirect()->back()->with('success', __('general.Deleted_Successfully'));
            }
            
        }else{

            return redirect()->back()->with('error', __('general.Delete_Denied'));
            
        }        
        
    }
}
