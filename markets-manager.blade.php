<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Markets
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg px-4 py-4">
                @if (session()->has('message'))
                    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3" role="alert">
                      <div class="flex">
                        <div>
                          <p class="text-sm">{{ session('message') }}</p>
                        </div>
                      </div>
                    </div>
                @endif
                <button wire:click="create()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded my-3">Create New Market</button>
                @if($isModalOpen)
                    @include('livewire.admin.market-create')
                @endif
                <table class="table-fixed w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 w-20">No.</th>
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Result Time</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($markets as $market)
                        <tr>
                            <td class="border px-4 py-2">{{ $market->sort_order }}</td>
                            <td class="border px-4 py-2">{{ $market->name }}</td>
                            <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($market->result_time)->format('h:i A') }}</td>
                            <td class="border px-4 py-2">
                                <button wire:click="toggleStatus({{ $market->id }})" class="font-bold py-1 px-2 rounded text-xs text-white {{ $market->is_active ? 'bg-green-500' : 'bg-red-500' }}">
                                    {{ $market->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="border px-4 py-2">
                                <button wire:click="edit({{ $market->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $markets->links() }}
                </div>
            </div>
        </div>
    </div>
</div>