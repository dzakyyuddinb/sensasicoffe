<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'taxEnabled' => Setting::taxEnabled(),
            'taxRate'    => Setting::taxRate(),
            'tableCount' => Setting::tableCount(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        Setting::set('tax_enabled', $request->boolean('tax_enabled') ? 1 : 0);
        Setting::set('tax_rate', $validated['tax_rate']);

        return back()->with('success', 'Pengaturan PPN disimpan.');
    }

    public function tables()
    {
        return view('admin.settings.tables', [
            'tableCount' => Setting::tableCount(),
        ]);
    }

    public function updateTables(Request $request)
    {
        $validated = $request->validate([
            'table_count' => 'required|integer|min:1|max:200',
        ]);

        Setting::set('table_count', $validated['table_count']);

        return redirect()->route('admin.tables')->with('success', 'Jumlah meja diperbarui.');
    }
}
