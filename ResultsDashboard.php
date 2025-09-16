<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Market;
use Carbon\Carbon;

class ResultsDashboard extends Component
{
    public function render()
    {
        $today = Carbon::today()->toDateString();
        $markets = Market::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['results' => function ($query) use ($today) {
                $query->where('result_date', $today);
            }])
            ->get();

        return view('livewire.results-dashboard', ['markets' => $markets]);
    }
}