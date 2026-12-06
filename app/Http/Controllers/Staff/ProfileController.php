<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CafeProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit() { return view('staff.profile', ['cafe' => CafeProfile::firstOrNew()]); }

    public function update(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'description' => 'nullable|max:1000', 'address' => 'nullable|max:300',
            'opening_hours' => 'nullable|max:150', 'phone' => 'nullable|max:30', 'email' => 'nullable|email', 'instagram' => 'nullable|max:60']);
        $cafe = CafeProfile::first();
        $cafe ? $cafe->update($d) : CafeProfile::create($d);
        return back()->with('success', 'Profil coffee shop disimpan.');
    }
}
