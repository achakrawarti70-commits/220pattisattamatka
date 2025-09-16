<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Market;
use Livewire\WithPagination;

class MarketsManager extends Component
{
    use WithPagination;

    public $name, $result_time, $sort_order = 0;
    public $market_id;
    public $isModalOpen = false;

    public function render()
    {
        return view('livewire.admin.markets-manager', [
            'markets' => Market::orderBy('sort_order')->paginate(10)
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->result_time = '';
        $this->sort_order = 0;
        $this->market_id = null;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'result_time' => 'required',
            'sort_order' => 'required|integer|min:0',
        ]);

        Market::updateOrCreate(['id' => $this->market_id], [
            'name' => $this->name,
            'result_time' => $this->result_time,
            'sort_order' => $this->sort_order,
        ]);

        session()->flash('message', $this->market_id ? 'Market Updated Successfully.' : 'Market Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $market = Market::findOrFail($id);
        $this->market_id = $id;
        $this->name = $market->name;
        $this->result_time = $market->result_time;
        $this->sort_order = $market->sort_order;

        $this->openModal();
    }
    
    public function toggleStatus($id)
    {
        $market = Market::findOrFail($id);
        $market->is_active = !$market->is_active;
        $market->save();
        session()->flash('message', 'Market status updated.');
    }
}