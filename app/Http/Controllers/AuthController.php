<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ── Registrasi User ───────────────────────────────
    public function registerUser(Request $request)
    {
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'proses validasi gagal',
                'data'    => $validator->errors(),
            ], 401);
        }

        $user           = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'proses registrasi berhasil',
        ], 200);
    }

    // ── Login User ────────────────────────────────────
    public function loginUser(Request $request)
    {
        $rules = [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'proses login gagal',
                'data'    => $validator->errors(),
            ], 401);
        }

        if (!Auth::attempt($request->only(['email', 'password']))) {
            return response()->json([
                'status'  => false,
                'message' => 'Login gagal, periksa email dan password Anda',
            ], 401);
        }

        $user = User::where('email', $request->email)->first();

        // Ambil role user dari tabel user_role
        $role = Role::join('user_role', 'user_role.role_id', '=', 'roles.id')
            ->join('users', 'users.id', '=', 'user_role.user_id')
            ->where('users.id', $user->id)
            ->pluck('roles.role_name')
            ->toArray();

        // Jika tidak punya role, beri akses penuh (*)
        if (empty($role)) {
            $role = ['*'];
        }

        return response()->json([
            'status'  => true,
            'message' => 'Login berhasil',
            'token'   => $user->createToken('api-product', $role)->plainTextToken,
        ], 200);
    }
}