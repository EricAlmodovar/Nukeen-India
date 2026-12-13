<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\Shift;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    /** Paso 1: formulario de fecha, turno y comensales */
    public function create()
    {
        return view('reservations.create', [
            'restaurant' => Restaurant::firstOrFail(),
            'shifts' => Shift::enabled()->orderBy('start_time')->get(),
        ]);
    }

    /** Paso 1 → 2: comprobar disponibilidad */
    public function check(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'shift_id' => 'required|exists:shifts,id',
            'guests' => 'required|integer|min:1|max:20',
        ]);

        $shift = Shift::findOrFail($data['shift_id']);
        $error = $this->service->checkAvailability($data['date'], $shift, $data['guests']);

        if ($error) {
            return back()->withInput()->withErrors(['availability' => $error]);
        }

        session(['reservation' => $data]);

        return redirect()->route('reservations.confirm');
    }

    /** Paso 2: resumen y datos de contacto */
    public function confirm()
    {
        $pending = session('reservation');

        if (!$pending) {
            return redirect()->route('reservations.create');
        }

        return view('reservations.confirm', [
            'restaurant' => Restaurant::firstOrFail(),
            'pending' => $pending,
            'shift' => Shift::findOrFail($pending['shift_id']),
            'user' => auth()->user(),
        ]);
    }

    /** Paso 2 → confirmación: volver a comprobar y guardar */
    public function store(Request $request)
    {
        $pending = session('reservation');

        if (!$pending) {
            return redirect()->route('reservations.create');
        }

        $contact = $request->validate([
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $shift = Shift::findOrFail($pending['shift_id']);

        $error = $this->service->checkAvailability($pending['date'], $shift, $pending['guests']);
        $reservation = $error ? null : $this->service->create(
            $pending['date'],
            $shift,
            $pending['guests'],
            $contact,
            auth()->user()
        );

        if (!$reservation) {
            return redirect()->route('reservations.create')
                ->withInput($pending)
                ->withErrors(['availability' => $error ?? 'Sorry, that table was just taken. Please try again.']);
        }

        session()->forget('reservation');

        return redirect()->route('reservations.show', $reservation);
    }

    /** Confirmación final con el localizador */
    public function show(Reservation $reservation)
    {
        return view('reservations.show', [
            'restaurant' => Restaurant::firstOrFail(),
            'reservation' => $reservation->load('shift', 'table'),
        ]);
    }
}