<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HabitacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Habitacion::with('hotel')->latest();
        $hoteles = Hotel::query()->orderBy('nombre');

        if (! $request->user()->isMasterAdmin()) {
            $query->where('hotel_id', $request->user()->hotel_id);
            $hoteles->whereKey($request->user()->hotel_id);
        }

        if ($request->filled('hotel_id')) {
            $query->where('hotel_id', $request->integer('hotel_id'));
        }

        if ($request->filled('estado')) {
            $query->where('estado', (string) $request->input('estado'));
        }

        return view('habitaciones.index', [
            'habitaciones' => $query->get(),
            'hoteles' => $hoteles->get(),
        ]);
    }

    public function create(Request $request)
    {
        $hoteles = Hotel::query()->orderBy('nombre');

        if (! $request->user()->isMasterAdmin()) {
            $hoteles->whereKey($request->user()->hotel_id);
        }

        return view('habitaciones.create', ['hoteles' => $hoteles->get()]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'hotel_id' => ['required', Rule::exists('hoteles', 'id')->where(fn ($query) => $user->isMasterAdmin() ? $query : $query->where('id', $user->hotel_id))],
            'numero' => 'required|string|max:20',
            'tipo' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Disponible,Ocupada,En limpieza,Mantenimiento',
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $this->storeRoomImage($request);
        unset($validated['image']);
        if ($imagePath !== null) {
            $validated['image_path'] = $imagePath;
        }

        Habitacion::create($validated);

        return redirect()->route('admin.habitaciones.index')->with('success', 'Habitación registrada correctamente.');
    }

    public function edit(Request $request, Habitacion $habitacion)
    {
        $this->ensureCanManageRoom($request, $habitacion);

        return view('habitaciones.edit', compact('habitacion'));
    }

    public function update(Request $request, Habitacion $habitacion)
    {
        $this->ensureCanManageRoom($request, $habitacion);

        $validated = $request->validate([
            'numero' => 'required|string|max:20',
            'tipo' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Disponible,Ocupada,En limpieza,Mantenimiento',
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $this->storeRoomImage($request);
        unset($validated['image']);
        if ($imagePath !== null) {
            $oldImagePath = $habitacion->image_path;
            $validated['image_path'] = $imagePath;
        }

        $habitacion->update($validated);

        if (isset($oldImagePath) && $oldImagePath && ! Storage::disk('public')->delete($oldImagePath)) {
            Log::warning('No se pudo eliminar la imagen anterior de una habitación.', [
                'habitacion_id' => $habitacion->id,
            ]);
        }

        return redirect()->route('admin.habitaciones.index')->with('success', 'Habitación actualizada correctamente.');
    }

    private function storeRoomImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->storePublicly('habitaciones', 'public');

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('No se pudo guardar la imagen de la habitación.');
        }

        return $path;
    }

    private function ensureCanManageRoom(Request $request, Habitacion $habitacion): void
    {
        abort_unless(
            $request->user()->isMasterAdmin() || $habitacion->hotel_id === $request->user()->hotel_id,
            404
        );
    }
}



