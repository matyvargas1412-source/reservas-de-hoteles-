<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservas = Reserva::with(['usuario', 'habitacion.hotel'])->latest();

        if (! $request->user()->isMasterAdmin()) {
            $reservas->whereHas('habitacion', fn ($query) => $query->where('hotel_id', $request->user()->hotel_id));
        }

        return view('admin.reservas.index', ['reservas' => $reservas->get()]);
    }

    public function updateStatus(Request $request, Reserva $reserva)
    {
        abort_unless($request->user()->isMasterAdmin() || $reserva->habitacion()->where('hotel_id', $request->user()->hotel_id)->exists(), 404);

        $validated = $request->validate(['estado' => ['required', 'in:Pendiente,Confirmada,Cancelada,Finalizada']]);
        $reserva->update($validated);

        return back()->with('success', 'El estado de la reserva fue actualizado.');
    }

    public function storePublic(Request $request)
    {
        $validated = $request->validate([
            'habitacion_id' => ['required', 'exists:habitaciones,id'],
            'fecha_entrada' => ['required', 'date', 'after_or_equal:today'],
            'fecha_salida' => ['required', 'date', 'after:fecha_entrada'],
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $reserva = DB::transaction(function () use ($validated) {
            $habitacion = Habitacion::whereKey($validated['habitacion_id'])->lockForUpdate()->firstOrFail();

            $ocupada = Reserva::where('habitacion_id', $habitacion->id)
                ->whereNotIn('estado', ['Cancelada', 'Finalizada'])
                ->where('fecha_entrada', '<', $validated['fecha_salida'])
                ->where('fecha_salida', '>', $validated['fecha_entrada'])
                ->exists();

            if ($habitacion->estado !== 'Disponible') {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'Esta habitación no está habilitada para reservas en este momento.',
                ]);
            }

            if ($ocupada) {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'Esta habitación ya tiene una reserva pendiente o confirmada para esas fechas. Elige otras fechas o una habitación distinta.',
                ]);
            }

            $guest = User::firstOrCreate(
                ['email' => strtolower($validated['email'])],
                ['name' => $validated['nombre'], 'password' => Str::random(48), 'role' => 'guest'],
            );

            if ($guest->role === 'guest' && $guest->name !== $validated['nombre']) {
                $guest->update(['name' => $validated['nombre']]);
            }

            return Reserva::create([
                'user_id' => $guest->id,
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $validated['fecha_entrada'],
                'fecha_salida' => $validated['fecha_salida'],
                'estado' => 'Pendiente',
            ]);
        });

        return redirect()->route('reservas.confirmacion', $reserva)->with('booking_reference', $reserva->id);
    }

    public function confirmation(Reserva $reserva)
    {
        abort_unless(session('booking_reference') === $reserva->id, 403);
        $reserva->load(['usuario', 'habitacion.hotel']);

        return view('public.confirmacion', compact('reserva'));
    }
}
