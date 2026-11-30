//	Define las direcciones de la página y a qué función llevan
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserManagementController;
use App\Models\Habitacion;
use App\Models\Hotel;
use App\Models\Reserva;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome', ['hoteles' => Hotel::withCount(['habitaciones' => fn ($q) => $q->where('estado', 'Disponible')])->latest()->take(6)->get()]))->name('home');
Route::view('/animacion-te-amo', 'public.te-amo')->name('public.animacion');
Route::get('/buscar', [CatalogController::class, 'search'])->name('buscar');
Route::get('/hoteles', [CatalogController::class, 'index'])->name('public.hoteles.index');
Route::get('/hoteles/{hotel}', [CatalogController::class, 'show'])->whereNumber('hotel')->name('public.hoteles.show');
Route::post('/reservas', [ReservationController::class, 'storePublic'])->middleware('throttle:8,1')->name('reservas.store');
Route::get('/reservas/{reserva}/confirmacion', [ReservationController::class, 'confirmation'])->name('reservas.confirmacion');

Route::get('/acceso', [AuthController::class, 'create'])->middleware('guest')->name('login');
Route::post('/acceso', [AuthController::class, 'store'])->middleware(['guest', 'throttle:6,1'])->name('login.store');
Route::post('/salir', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'hotel.staff'])->group(function () {
    Route::get('/', function () {
        $user = request()->user();
        $rooms = Habitacion::query();
        $reservations = Reserva::query();
        $hotels = Hotel::query();

        if (! $user->isMasterAdmin()) {
            $rooms->where('hotel_id', $user->hotel_id);
            $reservations->whereHas('habitacion', fn ($query) => $query->where('hotel_id', $user->hotel_id));
            $hotels->whereKey($user->hotel_id);
        }

        return view('admin.dashboard', [
            'hotelesCount' => (clone $hotels)->count(),
            'habitacionesCount' => $rooms->count(),
            'disponiblesCount' => (clone $rooms)->where('estado', 'Disponible')->count(),
            'ocupadasCount' => (clone $rooms)->where('estado', 'Ocupada')->count(),
            'limpiezaCount' => (clone $rooms)->where('estado', 'En limpieza')->count(),
            'reservasCount' => (clone $reservations)->whereNotIn('estado', ['Cancelada', 'Finalizada'])->count(),
            'hoteles' => $hotels->withCount('habitaciones')->latest()->take(4)->get(),
            'reservas' => $reservations->with(['usuario', 'habitacion.hotel'])->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::get('/hoteles', [HotelController::class, 'index'])->name('hoteles.index');
    Route::get('/habitaciones', [HabitacionController::class, 'index'])->name('habitaciones.index');
    Route::get('/habitaciones/{habitacion}/edit', [HabitacionController::class, 'edit'])->name('habitaciones.edit');
    Route::patch('/habitaciones/{habitacion}', [HabitacionController::class, 'update'])->name('habitaciones.update');
    Route::get('/reservas', [ReservationController::class, 'index'])->name('reservas.index');
    Route::patch('/reservas/{reserva}/estado', [ReservationController::class, 'updateStatus'])->name('reservas.estado');

    Route::middleware('hotel.master')->group(function () {
        Route::get('/hoteles/create', [HotelController::class, 'create'])->name('hoteles.create');
        Route::post('/hoteles', [HotelController::class, 'store'])->name('hoteles.store');
    });

    Route::middleware('hotel.admin')->group(function () {
        Route::get('/habitaciones/create', [HabitacionController::class, 'create'])->name('habitaciones.create');
        Route::post('/habitaciones', [HabitacionController::class, 'store'])->name('habitaciones.store');
        Route::get('/equipo', [UserManagementController::class, 'index'])->name('usuarios.index');
        Route::post('/equipo', [UserManagementController::class, 'store'])->name('usuarios.store');
        Route::patch('/equipo/{user}/estado', [UserManagementController::class, 'updateStatus'])->name('usuarios.estado');
    });
});
