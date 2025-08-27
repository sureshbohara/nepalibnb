<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserHostRequest;
use App\Http\Requests\UserHostProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\ImageUploadService;
use App\Models\Listing;
class UsersController extends Controller
{


    protected $imageUploadService;
    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function userLogin(){
        return view('pages.user_login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $user->update(['last_login_at' => now()]);
            if ($user->role === 'host') {
                return redirect()->route('host.dashboard')->with('success', 'Logged in as Host!');
            } else {
                return redirect()->route('guest.dashboard')->with('success', 'Logged in as Guest!');
            }
        }
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }


    public function userRegister(){
        return view('pages.user_registration');
    }

    public function register(UserHostRequest $request){
        $validated = $request->validated();
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'country' => $validated['country'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['is_host'] ? 'host' : 'guest',
        ]);

        Auth::login($user);

        if ($user->role === 'host') {
            return redirect()->route('host.dashboard')->with('success', 'Registration successful! Welcome, Host.');
        } else {
            return redirect()->route('guest.dashboard')->with('success', 'Registration successful! Welcome, Guest.');
        }
    }


    public function updateProfile(UserHostProfileRequest $request){
     $user = Auth::user();
     $data = $request->validated();
     // Handle image upload
       if ($request->hasFile('image')) {
         $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $user->image);
      }
     $user->update($data);
     return response()->json(['message' => 'Profile updated successfully!']);
    }


     public function updateProfilePassword(Request $request){
        $request->validate([
            'current_password'              => 'required',
            'new_password'                  => 'required|string|min:8|confirmed',
        ]);
        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['error' => 'Your current password is incorrect.'], 422);
        }
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json(['error' => 'New password cannot be the same as the current one.'], 422);
        }
        $user->password = Hash::make($request->new_password);
        $user->save();
        return response()->json(['message' => 'Password updated successfully.'], 200);
    }


}