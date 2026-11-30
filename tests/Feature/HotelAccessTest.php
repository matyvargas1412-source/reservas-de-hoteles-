<?php

namespace Tests\Feature;

use App\Models\Habitacion;
use App\Models\Hotel;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HotelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_admin_only_sees_and_manages_their_hotel(): void
    {
        [$hotel, $otherHotel, $room, $otherRoom, $branchAdmin] = $this->createHotelSetup();
        $guest = User::factory()->create(['role' => 'guest']);
        $reservation = Reserva::create([
            'user_id' => $guest->id,
            'habitacion_id' => $room->id,
            'fecha_entrada' => '2026-12-10',
            'fecha_salida' => '2026-12-12',
            'estado' => 'Pendiente',
        ]);
        $otherReservation = Reserva::create([
            'user_id' => $guest->id,
            'habitacion_id' => $otherRoom->id,
            'fecha_entrada' => '2026-12-10',
            'fecha_salida' => '2026-12-12',
            'estado' => 'Pendiente',
        ]);

        $this->actingAs($branchAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($hotel->nombre)
            ->assertDontSee($otherHotel->nombre);

        $this->get(route('admin.hoteles.index'))
            ->assertOk()
            ->assertSee($hotel->nombre)
            ->assertDontSee($otherHotel->nombre);

        $this->get(route('admin.habitaciones.index'))
            ->assertOk()
            ->assertSee($room->numero)
            ->assertDontSee($otherRoom->numero);

        $this->get(route('admin.habitaciones.edit', $room))->assertOk();
        $this->get(route('admin.habitaciones.edit', $otherRoom))->assertNotFound();

        $this->patch(route('admin.habitaciones.update', $room), [
            'numero' => '102',
            'tipo' => 'Suite',
            'precio' => 150,
            'estado' => 'Disponible',
        ])->assertRedirect(route('admin.habitaciones.index'));

        $this->assertDatabaseHas('habitaciones', ['id' => $room->id, 'numero' => '102']);

        $this->patch(route('admin.habitaciones.update', $otherRoom), [
            'numero' => '202',
            'tipo' => 'Suite',
            'precio' => 150,
            'estado' => 'Disponible',
        ])->assertNotFound();

        $this->get(route('admin.reservas.index'))
            ->assertOk()
            ->assertSee($hotel->nombre)
            ->assertDontSee($otherHotel->nombre);

        $otherBranchAdmin = User::factory()->create([
            'role' => 'admin',
            'hotel_id' => $otherHotel->id,
            'is_active' => true,
        ]);
        $this->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee($branchAdmin->email)
            ->assertDontSee($otherBranchAdmin->email);

        $this->patch(route('admin.reservas.estado', $otherReservation), ['estado' => 'Confirmada'])
            ->assertNotFound();

        $this->post(route('admin.habitaciones.store'), [
            'hotel_id' => $otherHotel->id,
            'numero' => '999',
            'tipo' => 'Suite',
            'precio' => 100,
            'estado' => 'Disponible',
        ])->assertSessionHasErrors('hotel_id');
    }

    public function test_master_admin_can_see_all_hotels_and_create_a_branch_account(): void
    {
        [$hotel, $otherHotel] = $this->createHotelSetup();
        $master = User::factory()->create(['role' => 'master_admin', 'hotel_id' => null, 'is_active' => true]);

        $this->actingAs($master)
            ->get(route('admin.hoteles.index'))
            ->assertOk()
            ->assertSee($hotel->nombre)
            ->assertSee($otherHotel->nombre);

        $this->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee($hotel->nombre)
            ->assertSee($otherHotel->nombre);

        $this->post(route('admin.usuarios.store'), [
            'name' => 'Admin Sucursal',
            'email' => 'sucursal@example.com',
            'password' => 'contrasena-segura',
            'password_confirmation' => 'contrasena-segura',
            'role' => 'admin',
            'hotel_id' => $otherHotel->id,
        ])->assertRedirect(route('admin.usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'sucursal@example.com',
            'role' => 'admin',
            'hotel_id' => $otherHotel->id,
        ]);
    }

    public function test_master_admin_can_upload_and_replace_a_room_image(): void
    {
        Storage::fake('public');
        [$hotel] = $this->createHotelSetup();
        $master = User::factory()->create(['role' => 'master_admin', 'hotel_id' => null, 'is_active' => true]);

        $this->actingAs($master)->post(route('admin.habitaciones.store'), [
            'hotel_id' => $hotel->id,
            'numero' => '301',
            'tipo' => 'Suite',
            'precio' => 180,
            'estado' => 'Disponible',
            'image' => UploadedFile::fake()->create('habitacion.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('admin.habitaciones.index'));

        $room = Habitacion::where('numero', '301')->firstOrFail();
        $originalImage = $room->image_path;
        $this->assertNotNull($originalImage);
        Storage::disk('public')->assertExists($originalImage);
        $this->get(route('admin.habitaciones.index'))->assertSee('storage/'.$originalImage);
        $this->get(route('public.hoteles.show', $hotel))->assertSee('storage/'.$originalImage);

        $this->patch(route('admin.habitaciones.update', $room), [
            'numero' => '301',
            'tipo' => 'Suite',
            'precio' => 180,
            'estado' => 'Disponible',
            'image' => UploadedFile::fake()->create('habitacion-nueva.png', 10, 'image/png'),
        ])->assertRedirect(route('admin.habitaciones.index'));

        $room->refresh();
        $this->assertNotSame($originalImage, $room->image_path);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($room->image_path);
    }

    public function test_public_hotel_hides_rooms_reserved_for_the_selected_dates(): void
    {
        [$hotel, , $room] = $this->createHotelSetup();
        $guest = User::factory()->create(['role' => 'guest']);
        $entrada = now()->addDays(10)->toDateString();
        $salida = now()->addDays(12)->toDateString();

        Reserva::create([
            'user_id' => $guest->id,
            'habitacion_id' => $room->id,
            'fecha_entrada' => $entrada,
            'fecha_salida' => $salida,
            'estado' => 'Pendiente',
        ]);

        $this->get(route('public.hoteles.show', $hotel)."?entrada={$entrada}&salida={$salida}")
            ->assertOk()
            ->assertDontSee('Habitación '.$room->numero)
            ->assertSee('No hay habitaciones disponibles para esas fechas.');
    }

    public function test_public_booking_returns_a_friendly_error_for_overlapping_reservations(): void
    {
        [$hotel, , $room] = $this->createHotelSetup();
        $guest = User::factory()->create(['role' => 'guest']);
        $entrada = now()->addDays(10)->toDateString();
        $salida = now()->addDays(12)->toDateString();

        Reserva::create([
            'user_id' => $guest->id,
            'habitacion_id' => $room->id,
            'fecha_entrada' => $entrada,
            'fecha_salida' => $salida,
            'estado' => 'Pendiente',
        ]);

        $this->from(route('public.hoteles.show', $hotel))
            ->followingRedirects()
            ->post(route('reservas.store'), [
                'habitacion_id' => $room->id,
                'fecha_entrada' => $entrada,
                'fecha_salida' => $salida,
                'nombre' => 'Nuevo huésped',
                'email' => 'nuevo@example.com',
            ])
            ->assertOk()
            ->assertSee('Esta habitación ya tiene una reserva pendiente o confirmada para esas fechas.')
            ->assertSee('name="entrada" type="date"', false)
            ->assertSee('value="'.$entrada.'"', false)
            ->assertDontSee('Habitación '.$room->numero);

        $this->assertDatabaseCount('reservas', 1);
    }

    public function test_login_page_has_csrf_token_and_master_account_can_sign_in(): void
    {
        User::factory()->create([
            'email' => 'master@example.com',
            'password' => 'contrasena-segura',
            'role' => 'master_admin',
            'hotel_id' => null,
            'is_active' => true,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="_token"', false);

        $this->post(route('login.store'), [
            'email' => 'master@example.com',
            'password' => 'contrasena-segura',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_branch_admin_cannot_register_a_hotel_or_create_another_branch_admin(): void
    {
        [$hotel, , , , $branchAdmin] = $this->createHotelSetup();

        $this->actingAs($branchAdmin)
            ->get(route('admin.hoteles.create'))
            ->assertForbidden();

        $this->post(route('admin.usuarios.store'), [
            'name' => 'Otro administrador',
            'email' => 'otro-admin@example.com',
            'password' => 'contrasena-segura',
            'password_confirmation' => 'contrasena-segura',
            'role' => 'admin',
            'hotel_id' => $hotel->id,
        ])->assertSessionHasErrors('role');

        $this->post(route('admin.usuarios.store'), [
            'name' => 'Personal local',
            'email' => 'personal-local@example.com',
            'password' => 'contrasena-segura',
            'password_confirmation' => 'contrasena-segura',
            'role' => 'staff',
        ])->assertRedirect(route('admin.usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'personal-local@example.com',
            'role' => 'staff',
            'hotel_id' => $hotel->id,
        ]);
    }

    private function createHotelSetup(): array
    {
        $hotel = Hotel::create(['nombre' => 'Hotel Norte', 'direccion' => 'Calle Norte']);
        $otherHotel = Hotel::create(['nombre' => 'Hotel Sur', 'direccion' => 'Calle Sur']);
        $room = Habitacion::create([
            'hotel_id' => $hotel->id,
            'numero' => '101',
            'tipo' => 'Doble',
            'precio' => 100,
            'estado' => 'Disponible',
        ]);
        $otherRoom = Habitacion::create([
            'hotel_id' => $otherHotel->id,
            'numero' => '201',
            'tipo' => 'Doble',
            'precio' => 100,
            'estado' => 'Disponible',
        ]);
        $branchAdmin = User::factory()->create(['role' => 'admin', 'hotel_id' => $hotel->id, 'is_active' => true]);

        return [$hotel, $otherHotel, $room, $otherRoom, $branchAdmin];
    }
}
