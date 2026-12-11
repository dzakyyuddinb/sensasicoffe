<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('admin.settings.index', [
            'taxEnabled'    => Setting::taxEnabled(),
            'taxRate'       => Setting::taxRate(),
            'tableCount'    => Setting::tableCount(),
            'isSuperAdmin'  => $user->isSuperAdmin(),
            'canManageFood' => $user->canAccessType('food'),
            'canManageDrink'=> $user->canAccessType('drink'),
            'qrisFood'      => Setting::qris('food'),
            'qrisDrink'     => Setting::qris('drink'),
            'qrisFoodName'  => Setting::qrisMerchantName('food'),
            'qrisDrinkName' => Setting::qrisMerchantName('drink'),
        ]);
    }

    public function updateQris(Request $request)
    {
        $validated = $request->validate([
            'type'          => 'required|in:food,drink',
            'merchant_name' => 'nullable|string|max:100',
            'qris_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'remove_image'  => 'nullable|boolean',
        ]);

        $type = $validated['type'];
        if (!auth()->user()->canAccessType($type)) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah QRIS divisi lain.');
        }

        $label = $type === 'drink' ? 'Minuman' : 'Makanan';
        $merchantName = trim((string) ($validated['merchant_name'] ?? ''));
        Setting::set("qris_{$type}_name", $merchantName !== '' ? $merchantName : "Sensasi Coffe - {$label}");

        $existingPath = Setting::qrisImagePath($type);

        if ($request->boolean('remove_image')) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }
            Setting::set("qris_{$type}_image", '');
            return back()->with('success', "QRIS {$label} berhasil dihapus.");
        }

        if ($request->hasFile('qris_image')) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }
            $storedPath = $request->file('qris_image')->store('qris', 'public');
            Setting::set("qris_{$type}_image", $storedPath);
        }

        return back()->with('success', "QRIS GoPay Merchant {$label} berhasil disimpan.");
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
