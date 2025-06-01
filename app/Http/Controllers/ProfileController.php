<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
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

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('name') AND $request->user()->isDirty('email')) {

            $request->user()->name = $request->name;
            $request->user()->email_verified_at = Now();

        }elseif ($request->user()->isDirty('name')) {

            $request->user()->name = $request->name;

        }elseif ($request->user()->isDirty('email')) {

            $request->user()->email_verified_at = Now();

        }

        $request->user()->save();

            return Redirect::route('profile.edit')->with('status', 'profile-updated');



        return redirect()->back()->with('error', __('general.Update_Denied'));

        
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {

        if (Auth::user()->role === 'Admin' OR Auth::user()->email === 'admin@admin.com' OR Auth::user()->email === 'user@admin.com') {

            return redirect()->back()->with('error', __('general.Delete_Denied')); // We protect Admins and Admin & User default accounts from deleting their own account. The Admins Role accounts can be deleted from Settings-User Menu by an Admin. The default can't be deleted, because are as backup for deletetion disaster purpose and for maintenance by an IT Support or Developer. Ofcourse the default passwords accounts must be changed by the app owner for security reason. One Admin can't delete his account, but other Admin can do. So, all the time at least one Admin account will be active.

        }else{

            $request->validateWithBag('userDeletion', [
                'password' => ['required', 'current_password'],
            ]);

            $user = $request->user();
            $userid = $user->id;

            // Delete the user's CarDoc folder if it exists
            $cardoc = CarDoc::where('created_by', $userid)->first();
            if ($cardoc) {
                $folderPath = public_path('/myfiles/uploads/Car/' . $cardoc->carpath);
                if (File::exists($folderPath)) {
                    File::deleteDirectory($folderPath);
                }
            }

            // Delete all related records in bulk by "created_by" user ID
            $models = [
                CarDoc::class,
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

            foreach ($models as $model) {
                $model::where('created_by', $userid)->delete();
            }

            // Logout the user and delete user record
            Auth::logout();

            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/');
        }
    }
}
