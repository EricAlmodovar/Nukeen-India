<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('name')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50|unique:tables,name',
            'location' => 'nullable|string|max:100',
            'min_capacity' => 'required|integer|min:1|max:50',
            'max_capacity' => 'required|integer|gte:min_capacity|max:50',
        ]);

        $data['is_enabled'] = $request->boolean('is_enabled');

        Table::create($data);

        return redirect()->route('admin.tables.index')->with('success', 'Table created.');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50|unique:tables,name,' . $table->id,
            'location' => 'nullable|string|max:100',
        ]);

        $data['is_enabled'] = $request->boolean('is_enabled');

        $table->update($data);

        return redirect()->route('admin.tables.index')->with('success', 'Table updated.');
    }

    public function destroy(Table $table)
    {
        if ($table->reservations()->exists()) {
            return back()->with('error', 'This table has reservations. Disable it instead of deleting it.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Table deleted.');
    }
}