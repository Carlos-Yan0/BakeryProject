<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{

    public function index(): View{
        $users = User::all();

        return view('users.index', ['users' => $users]);
    }

    #create user
    public function store(Request $request): RedirectResponse{

        $validate = $request->validate([
            "name"=> 'required|string|min:3|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|max:100|min:6',
            'role' => 'required|string|in:cashier,manager,stock_clerk',
        ]);

        $validate['password'] = Hash::make($validate['password']);

        User::create($validate);

        return redirect()->route('users')->with('success','User created succesfully');
    }

    public function update(Request $request, string $id): RedirectResponse{
        $user = User::findOrFail($id);
        
        Gate::authorize('default_user', $user);

        $validated = $request->validate([
            "name"=> 'required|string|min:3|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'password' => 'required|max:100|min:6',
            'role' => 'required|string|in:cashier,manager,stock_clerk',
        ]);

        $user->update($validated);

        return redirect()->route('users')->with('success', 'user updated successfully');
    }

    public function state(string $id): RedirectResponse{
        $user = User::findOrFail($id);
        
        Gate::authorize('default_user', $user);

        if(!$user->active){
            $user->active = true;
            $user->save();
            return redirect()->route('users')->with('success', 'user activated successfully');
        }

        $user->active = false;
        $user->save();
        return redirect()->route('users')->with('success', 'user inactivated successfully');
    }


    #Login
    public function authenticate(Request $request): RedirectResponse{

    $validate = $request->validate([
        'email' => 'required|email|max:100',
        'password' => 'required|max:100|min:6',
    ]);

    $validate['active'] = true;

    if(Auth::attempt($validate)){
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Login successfully');
    }

    return back()->withErrors([
        'email' => 'the provided credentials do not match our records',
    ])->onlyInput('email');
    
    }

    public function logout(Request $request): RedirectResponse{

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
