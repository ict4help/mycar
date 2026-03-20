<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Setting;
use App\Models\EmailLog;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Block Registration
        $registrationstatus1 = Setting::orderBy('id', 'desc')->value('registrationstatus');

        if ($registrationstatus1 === 'Disabled') {
            abort(403, 'You cannot Register since is Disabled.');
        }

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'min:6', 'max:45'],
            'email' => ['required', 'string', 'lowercase', 'email', 'min:6', 'max:45', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],            
        ]);

        //dd($test);
        $user = User::create([
            'name' => $request->name,
            'role' => 'User',
            'status' => 'Disabled',
            'language' => 'en',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'created_by' => '0',
            'updated_by' => '0',
        ]);

        event(new Registered($user));

        Auth::login($user);

        $app_email1 = Setting::orderBy('id', 'desc')->value('app_email');
        $lastid = User::max('id');
        EmailLog::create([
            'to_email' => $app_email1,
            'subject' => 'MyCar - User Registration',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        \Log::debug('-------------------------------------');
        \Log::debug(now() . 'MyCar - New User Registration');
        \Log::debug('-------------------------------------');

        Mail::html("<h3>MyCar - New User Registration</h3><p>A new User (<a href='" . route('user.edit', $lastid) . "' target='_blank'>{$request->name}</a>) has been Registered at <strong>" . now() . "</strong>.</p><p>This is an automated message.</p>", function ($message) use ($app_email1) {$message->to($app_email1)->subject('MyCar - New User Registration');});

        // return redirect(RouteServiceProvider::HOME);

        // Logout immediately after registration
        Auth::logout();

        return redirect('/registration-message');
    }
}
