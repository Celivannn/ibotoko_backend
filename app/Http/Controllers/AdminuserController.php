<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index() { return AdminUser::all(); }
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:admin_users,email',
            'password'=>'required|string|min:6',
        ]);
        return AdminUser::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);
    }
    public function show(AdminUser $admin) { return $admin; }
    public function update(Request $request, AdminUser $admin)
    {
        $admin->update($request->only('name','email'));
        if($request->password) $admin->update(['password'=>Hash::make($request->password)]);
        return $admin;
    }
    public function destroy(AdminUser $admin) { $admin->delete(); return response()->json(['message'=>'Admin deleted']); }
}
