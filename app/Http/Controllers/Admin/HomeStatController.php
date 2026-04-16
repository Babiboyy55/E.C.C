<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeStat;
use Illuminate\Http\Request;

class HomeStatController extends Controller
{
    public function edit()
    {
        $homeStats = HomeStat::query()->first();

        return view('admin.home-stats.edit', [
            'homeStats' => $homeStats,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'stat1_value' => 'required|string|max:20',
            'stat1_label' => 'required|string|max:50',
            'stat2_value' => 'required|string|max:20',
            'stat2_label' => 'required|string|max:50',
            'stat3_value' => 'required|string|max:20',
            'stat3_label' => 'required|string|max:50',
            'stat4_value' => 'required|string|max:20',
            'stat4_label' => 'required|string|max:50',
        ]);

        $homeStats = HomeStat::query()->first() ?? new HomeStat();
        $homeStats->fill($data);
        $homeStats->save();

        return redirect()->route('admin.home-stats.edit')->with('success', 'Cap nhat thanh cong.');
    }
}
