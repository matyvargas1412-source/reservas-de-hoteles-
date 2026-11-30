<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $hoteles = Hotel::withCount('habitaciones')->latest();

        if (! $request->user()->isMasterAdmin()) {
            $hoteles->whereKey($request->user()->hotel_id);
        }

        return view('hoteles.index', ['hoteles' => $hoteles->get()]);
    }

    public function create()
    {
        return view('hoteles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
        ]);

        Hotel::create($validated);

        return redirect()->route('admin.hoteles.index')->with('success', 'Hotel registrado correctamente.');
    }
}

