<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Market;
use Carbon\Carbon;
use Livewire\WithPagination;

class MarketCharts extends Component
{
    use WithPagination;

    public $market;

    public function mount(Market $market)
    {
        $this->market = $market;
    }

    public function render()
    {
        $todayResult = $this->market->results()->where('result_date', Carbon::today()->toDateString())->first();

        // Complex logic to group results by week for the chart
        $results = $this->market->results()
            ->orderBy('result_date', 'desc')
            ->paginate(52); // Approx 1 year of weekly data

        $weeklyResults = $results->getCollection()->groupBy(function ($date) {
            return Carbon::parse($date->result_date)->startOfWeek()->format('Y-m-d');
        })->map(function ($week) {
            $days = collect();
            for ($i = 0; $i < 7; $i++) {
                $day = Carbon::parse($week->first()->result_date)->startOfWeek()->addDays($i);
                $resultForDay = $week->firstWhere('result_date', $day->toDateString());
                $days->put($day->format('D'), $resultForDay);
            }
            return [
                'range' => Carbon::parse($week->first()->result_date)->startOfWeek()->format('d/m/y') . ' to ' . Carbon::parse($week->first()->result_date)->endOfWeek()->format('d/m/y'),
                'days' => $days
            ];
        });

        return view('livewire.market-charts', [
            'todayResult' => $todayResult,
            'weeklyResults' => $weeklyResults,
            'resultsPaginator' => $results,
        ]);
    }
}