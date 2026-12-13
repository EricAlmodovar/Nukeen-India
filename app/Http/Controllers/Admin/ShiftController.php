<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('start_time')->get();
        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'start_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:15|max:720',
        ]);

        $shift = new Shift($data);
        $shift->is_enabled = $request->boolean('is_enabled');

        if ($shift->is_enabled && $conflict = $this->findConflict($shift)) {
            return back()->withInput()->withErrors([
                'start_time' => "This shift overlaps with \"{$conflict->name}\" ({$conflict->startLabel()} – {$conflict->endLabel()}).",
            ]);
        }

        $shift->save();

        return redirect()->route('admin.shifts.index')->with('success', 'Shift created.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $shift->name = $data['name'];
        $shift->is_enabled = $request->boolean('is_enabled');

        if ($shift->is_enabled && $conflict = $this->findConflict($shift)) {
            return back()->withInput()->withErrors([
                'is_enabled' => "Can't enable it: it overlaps with \"{$conflict->name}\" ({$conflict->startLabel()} – {$conflict->endLabel()}).",
            ]);
        }

        $shift->save();

        return redirect()->route('admin.shifts.index')->with('success', 'Shift updated.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->reservations()->exists()) {
            return back()->with('error', 'This shift has reservations. Disable it instead of deleting it.');
        }

        $shift->delete();

        return redirect()->route('admin.shifts.index')->with('success', 'Shift deleted.');
    }

    private function findConflict(Shift $shift): ?Shift
    {
        return Shift::enabled()
            ->when($shift->exists, fn($query) => $query->where('id', '!=', $shift->id))
            ->get()
            ->first(fn($other) => $shift->overlapsWith($other));
    }
}