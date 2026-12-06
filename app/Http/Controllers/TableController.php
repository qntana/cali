<?php
namespace App\Http\Controllers;

use App\Models\CafeTable;

class TableController extends Controller
{
    // Dibuka saat pelanggan scan QR di meja
    public function scan($token)
    {
        $table = CafeTable::where('token', $token)->firstOrFail();
        session(['table_id' => $table->id, 'order_type' => 'dine_in']);
        return redirect()->route('start');
    }

    // Simpan pilihan dine-in/takeaway + nomor meja (halaman sambutan & bottom sheet "Ganti")
    public function context(\Illuminate\Http\Request $r)
    {
        $d = $r->validate([
            'order_type' => 'required|in:dine_in,takeaway',
            'table_id' => 'required_if:order_type,dine_in|nullable|exists:cafe_tables,id',
            'to' => 'nullable|string',
        ], ['table_id.required_if' => 'Pilih nomor meja dulu.']);
        session(['order_type' => $d['order_type']]);
        if ($d['order_type'] === 'dine_in') session(['table_id' => $d['table_id']]); else session()->forget('table_id');
        $label = $d['order_type'] === 'dine_in' ? 'Dine-in, Meja ' . CafeTable::find($d['table_id'])->number : 'Takeaway';
        $res = ($d['to'] ?? '') === 'back' ? back() : redirect()->route('menu');
        return $res->with('success', 'Pesanan untuk: ' . $label);
    }
}
