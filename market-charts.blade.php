<div class="text-white">
    <h1 class="text-4xl font-bold text-center text-cyan-400 mb-4">{{ $market->name }}</h1>

    <div class="bg-gray-800 rounded-lg shadow-lg p-6 mb-8 text-center">
        <h2 class="text-xl text-gray-400 mb-2">Today's Result</h2>
        @if($todayResult)
            <p class="text-5xl font-bold text-green-400 tracking-widest font-mono">
                {{ $todayResult->open_panna }}-{{ $todayResult->jodi }}-{{ $todayResult->close_panna }}
            </p>
        @else
            <p class="text-3xl font-semibold text-yellow-400 animate-pulse">Waiting...</p>
        @endif
        <button wire:click="$refresh" class="mt-4 bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
            Refresh Result
        </button>
    </div>

    <div class="bg-gray-800 rounded-lg shadow-lg p-4">
        <h2 class="text-2xl font-bold text-center text-cyan-400 mb-4">Penal Chart</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-center text-sm">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="p-2">Date Range</th>
                        <th class="p-2">Mon</th>
                        <th class="p-2">Tue</th>
                        <th class="p-2">Wed</th>
                        <th class="p-2">Thu</th>
                        <th class="p-2">Fri</th>
                        <th class="p-2">Sat</th>
                        <th class="p-2">Sun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($weeklyResults as $week)
                    <tr class="bg-gray-800 hover:bg-gray-700/50">
                        <td class="p-2 font-semibold">{{ $week['range'] }}</td>
                        @foreach($week['days'] as $result)
                            <td class="p-2 font-mono">
                                @if($result)
                                    <span class="text-green-400">{{ $result->open_panna }}</span><br>
                                    <span class="font-bold text-lg">{{ $result->jodi }}</span><br>
                                    <span class="text-green-400">{{ $result->close_panna }}</span>
                                @else
                                    <span class="text-gray-500">N/A</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-4 text-center text-gray-400">No historical data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $resultsPaginator->links() }}
        </div>
    </div>
</div>