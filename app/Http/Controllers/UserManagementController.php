<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profil;
use App\Models\AdminRole;
use Illuminate\Http\Request;
use App\Models\ImageProperty;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('dashboard.users.index', [
            'profils' => Profil::latest()->get(),
            'users' => User::with('adminRole')->get(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.users.create', [
            'profils' => Profil::latest()->get(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
            'users' => User::all(),
            'adminRoles' => AdminRole::orderBy('display_name')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|min:3|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
            'admin_role_id' => 'nullable|exists:admin_roles,id',
        ]);

        // Set admin status based on checkbox
        $validatedData['is_admin'] = $request->has('is_admin');
        $validatedData['is_superadmin'] = $request->has('is_superadmin');

        // Set admin_role_id to null if not admin
        if (!$validatedData['is_admin']) {
            $validatedData['admin_role_id'] = null;
        }

        // Hash password
        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        return redirect('/dashboard/users')->with('success', 'User has been created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        return view('dashboard.users.edit', [
            'profils' => Profil::latest()->get(),
            'user' => $user,
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
            'users' => User::all(),
            'adminRoles' => AdminRole::orderBy('display_name')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {

        $rules = [
            'name' => 'required|max:255',
            'admin_role_id' => 'nullable|exists:admin_roles,id',
        ];

        if($request->username != $user->username) {
            $rules['username'] = 'required|min:3|max:255|unique:users';
        }

        if($request->email != $user->email) {
            $rules['email'] = 'required|email:dns|unique:users';
        }

        if (!$user->is_superadmin) {
            $rules['password'] = [
                'required',
                Password::min(8)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), 
            ];
        }

        $validatedData = $request->validate($rules);

        if($request->has('is_admin') || $user->is_superadmin){
            $validatedData['is_admin'] = true;
        } else {
            $validatedData['is_admin'] = false;
            $validatedData['admin_role_id'] = null; // Clear admin role if not admin
        }

        // Set admin_role_id to null if not admin
        if (!$validatedData['is_admin']) {
            $validatedData['admin_role_id'] = null;
        }

        if($request->has('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }
 
        User::where('id', $user->id)->update($validatedData);

        return redirect('/dashboard/users')->with('success', 'User has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        // Prevent deleting superadmin
        if ($user->is_superadmin) {
            return back()->with('error', 'Cannot delete super administrator account!');
        }
        
        // Prevent user from deleting themselves
        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'Cannot delete your own account!');
        }
        
        $userName = $user->name;
        $user->delete();
        
        return redirect('/dashboard/users')->with('success', "User '$userName' has been deleted successfully!");
    }
}
