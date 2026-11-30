<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('hotel')->whereIn('role', ['admin', 'staff'])->orderBy('name');

        if (! $request->user()->isMasterAdmin()) {
            $users->where('hotel_id', $request->user()->hotel_id);
        }

        return view('admin.usuarios.index', [
            'users' => $users->get(),
            'hoteles' => $request->user()->isMasterAdmin() ? Hotel::orderBy('nombre')->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $user = $request->user();
        $roles = $user->isMasterAdmin() ? ['admin', 'staff'] : ['staff'];
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'role' => ['required', Rule::in($roles)],
            'hotel_id' => [$user->isMasterAdmin() ? 'required' : 'nullable', Rule::exists('hoteles', 'id')->where(fn ($query) => $user->isMasterAdmin() ? $query : $query->where('id', $user->hotel_id))],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'hotel_id' => $user->isMasterAdmin() ? $validated['hotel_id'] : $user->hotel_id,
            'is_active' => true,
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'La cuenta quedó creada y ya puede ingresar.');
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['admin', 'staff'], true)
            && ($request->user()->isMasterAdmin() || $user->hotel_id === $request->user()->hotel_id), 404);
        abort_if($user->is($request->user()), 422, 'No puedes desactivar tu propia cuenta.');

        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        $user->update(['is_active' => $validated['is_active']]);

        return redirect()->route('admin.usuarios.index')->with('success', $user->is_active ? 'La cuenta fue activada.' : 'El acceso de la cuenta fue desactivado.');
    }
}
