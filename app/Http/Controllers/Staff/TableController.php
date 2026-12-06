<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    public function index() { return view('staff.tables', ['tables' => CafeTable::orderByRaw('CAST(number AS UNSIGNED), number')->get()]); }

    public function store(Request $r)
    {
        $d = $r->validate(['number' => 'required|string|max:20|unique:cafe_tables,number']);
        CafeTable::create($d + ['token' => Str::random(24)]);
        return back()->with('success', 'Meja ' . $d['number'] . ' ditambahkan.');
    }

    public function destroy(CafeTable $table)
    {
        $table->delete();
        return back()->with('success', 'Meja dihapus. QR lama tidak berlaku lagi.');
    }
}
