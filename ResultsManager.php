<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Market;
use App\Models\Result;
use Carbon\Carbon;

class ResultsManager extends Component
{
    public $markets;
    public $results = [];
    public $result_date;

    public function mount()
    {
        $this->result_date = Carbon::today()->toDateString();
        $this->loadResults();
    }

    public function loadResults()
    {
        $this->markets = Market::where('is_active', true)->orderBy('sort_order')->get();
        $existingResults = Result::where('result_date', $this->result_date)
            ->get()
            ->keyBy('market_id');

        $this->results = [];
        foreach ($this->markets as $market) {
            $this->results[$market->id] = [
                'open_panna' => $existingResults[$market->id]['open_panna'] ?? '',
                'jodi' => $existingResults[$market->id]['jodi'] ?? '',
                'close_panna' => $existingResults[$market->id]['close_panna'] ?? '',
            ];
        }
    }
    
    public function updatedResultDate()
    {
        $this->loadResults();
    }

    public function saveResults()
    {
        $this->validate([
            'results.*.open_panna' => ['nullable', 'digits:3'],
            'results.*.jodi' => ['nullable', 'digits:2'],
            'results.*.close_panna' => ['nullable', 'digits:3'],
        ]);

        foreach ($this->results as $marketId => $resultData) {
            // Only save if at least one field is filled
            if (!empty($resultData['open_panna']) && !empty($resultData['jodi']) && !empty($resultData['close_panna'])) {
                Result::updateOrCreate(
                    [
                        'market_id' => $marketId,
                        'result_date' => $this->result_date,
                    ],
                    [
                        'open_panna' => $resultData['open_panna'],
                        'jodi' => $resultData['jodi'],
                        'close_panna' => $resultData['close_panna'],
                    ]
                );
            }
        }

        session()->flash('message', 'Results for ' . Carbon::parse($this->result_date)->format('d-M-Y') . ' saved successfully.');
    }


    public function render()
    {
        return view('livewire.admin.results-manager');
    }
}