<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Results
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
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Results for Date:</h3>
                    <input type="date" wire:model.live="result_date" class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">
                </div>

                <form wire:submit.prevent="saveResults">
                    <div class="space-y-4">
                        @foreach($markets as $market)
                        <div class="p-4 border rounded-lg">
                            <h4 class="font-semibold text-lg">{{ $market->name }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                                <div>
                                    <label for="open_panna_{{$market->id}}">Open Panna</label>
                                    <input type="text" id="open_panna_{{$market->id}}" wire:model="results.{{$market->id}}.open_panna" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" maxlength="3">
                                    @error('results.'.$market->id.'.open_panna') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="jodi_{{$market->id}}">Jodi</label>
                                    <input type="text" id="jodi_{{$market->id}}" wire:model="results.{{$market->id}}.jodi" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" maxlength="2">
                                    @error('results.'.$market->id.'.jodi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="close_panna_{{$market->id}}">Close Panna</label>
                                    <input type="text" id="close_panna_{{$market->id}}" wire:model="results.{{$market->id}}.close_panna" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" maxlength="3">
                                    @error('results.'.$market->id.'.close_panna') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Save All Results
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>