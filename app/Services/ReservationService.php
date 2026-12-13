<?php

namespace App\Services;

use App\Models\Restaurant;
use App\Models\Shift;
use App\Models\Table;
use Carbon\Carbon;
use App\Models\Reservation;
use App\Models\User;

class ReservationService
{
    /**
     * Comprueba si se puede reservar.
     * Devuelve null si todo es correcto, o un texto con el motivo si no.
     */
    public function checkAvailability(string $date, Shift $shift, int $guests): ?string
    {
        $restaurant = Restaurant::firstOrFail();
        $start = $shift->startsAtOn($date);
        $end = $shift->endsAtOn($date);

        // 1. El restaurante abre ese día
        if (!$restaurant->isOpenOn($date)) {
            return "The restaurant is closed on {$restaurant->closingDayName()}s.";
        }

        // 2. El turno está habilitado
        if (!$shift->is_enabled) {
            return 'This shift is not available.';
        }

        // 3. El turno aún no ha empezado
        if ($start->isPast()) {
            return 'This shift has already started. Please choose a later one.';
        }

        // 4. Hay alguna mesa libre con capacidad suficiente
        if (!$this->findBestTable($start, $end, $guests)) {
            return "Sorry, there are no tables available for {$guests} guests in this shift.";
        }

        return null;
    }

    /**
     * Devuelve la mesa libre más adecuada, o null si no hay ninguna.
     */
    public function findBestTable(Carbon $start, Carbon $end, int $guests): ?Table
    {
        return Table::enabled()
            ->where('min_capacity', '<=', $guests)
            ->where('max_capacity', '>=', $guests)
            ->whereDoesntHave('reservations', function ($query) use ($start, $end) {
                $query->where('status', 'confirmed')
                    ->where('starts_at', '<', $end)
                    ->where('ends_at', '>', $start);
            })
            ->orderBy('max_capacity')
            ->orderBy('id')
            ->first();
    }

    /**
     * Asigna la mejor mesa y guarda la reserva.
     * Devuelve null si ya no queda ninguna mesa libre.
     */
    public function create(string $date, Shift $shift, int $guests, array $contact, ?User $user = null): ?Reservation
    {
        $start = $shift->startsAtOn($date);
        $end = $shift->endsAtOn($date);

        $table = $this->findBestTable($start, $end, $guests);

        if (!$table) {
            return null;
        }

        return Reservation::create([
            'locator' => $this->generateLocator(),
            'table_id' => $table->id,
            'shift_id' => $shift->id,
            'user_id' => $user?->id,
            'date' => $date,
            'starts_at' => $start,
            'ends_at' => $end,
            'guests' => $guests,
            'name' => $contact['name'],
            'lastname' => $contact['lastname'],
            'email' => $contact['email'],
            'phone' => $contact['phone'],
            'status' => 'confirmed',
        ]);
    }

    /**
     * Genera un localizador de 8 caracteres que no exista todavía.
     */
    private function generateLocator(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $locator = '';
            for ($i = 0; $i < 8; $i++) {
                $locator .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (Reservation::where('locator', $locator)->exists());

        return $locator;
    }
}