<?php

//	Contiene la lógica que atiende las solicitudes.

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Hotel;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        $hoteles = Hotel::withCount(['habitaciones' => fn ($query) => $query->where('estado', 'Disponible')])
            ->latest()->get();

        return view('public.hoteles', compact('hoteles'));
    }

    public function search(Request $request)
    {
        $filters = $request->validate([
            'destino' => ['nullable', 'string', 'max:120'],
            'entrada' => ['nullable', 'date', 'after_or_equal:today'],
            'salida' => ['nullable', 'date', 'after:entrada'],
        ]);

        $hoteles = Hotel::query()
            ->when($filters['destino'] ?? null, fn ($q, $v) => $q->where(fn ($nested) => $nested->where('nombre', 'like', "%{$v}%")->orWhere('direccion', 'like', "%{$v}%")))
            ->with(['habitaciones' => function ($query) use ($filters) {
                $query->where('estado', 'Disponible');
                if (! empty($filters['entrada']) && ! empty($filters['salida'])) {
                    $query->whereDoesntHave('reservas', fn ($reservas) => $reservas
                        ->whereNotIn('estado', ['Cancelada', 'Finalizada'])
                        ->where('fecha_entrada', '<', $filters['salida'])
                        ->where('fecha_salida', '>', $filters['entrada']));
                }
            }])->get();

        return view('public.resultados', compact('hoteles', 'filters'));
    }

    public function show(Hotel $hotel, Request $request)
    {
        $filters = $request->validate([
            'entrada' => ['nullable', 'date', 'after_or_equal:today'],
            'salida' => ['nullable', 'date', 'after:entrada'],
        ]);
        $filters['entrada'] = $filters['entrada'] ?? $request->old('fecha_entrada');
        $filters['salida'] = $filters['salida'] ?? $request->old('fecha_salida');

        $habitaciones = $hotel->habitaciones()->where('estado', 'Disponible')->get();

        if (! empty($filters['entrada']) && ! empty($filters['salida'])) {
            $habitaciones = $habitaciones->reject(fn (Habitacion $room) => $room->reservas()
                ->whereNotIn('estado', ['Cancelada', 'Finalizada'])
                ->where('fecha_entrada', '<', $filters['salida'])
                ->where('fecha_salida', '>', $filters['entrada'])->exists())->values();
        }

        return view('public.hotel', compact('hotel', 'habitaciones', 'filters'));
    }
}
