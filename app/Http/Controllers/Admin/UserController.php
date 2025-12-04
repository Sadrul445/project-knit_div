<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth','role:Admin,HR']);
    // }

    public function index()
    {
        $users = User::with('roles','brand')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $brands = Brand::all();
        return view('admin.users.create', compact('roles','brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'role'=>'required',
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'brand_id'=>$request->brand_id,
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success','User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $brands = Brand::all();
        return view('admin.users.edit', compact('user','roles','brands'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'role'=>'required',
        ]);

        $user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'brand_id'=>$request->brand_id ?? null,
        ]);

        $user->syncRoles($request->role);

        if($request->password){
            $user->update(['password'=>Hash::make($request->password)]);
        }

        return redirect()->route('users.index')->with('success','User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully.');
    }

    // public function show(User $user)
    // {
    //     return view('admin.users.show', compact('user'));
    // }
}
