<div wire:poll.30s class="space-y-4">
    <h1 class="text-3xl font-bold text-white text-center mb-6">Today's Results</h1>
    @forelse($markets as $market)
        <div class="bg-gray-800 rounded-lg shadow-lg p-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-cyan-400">{{ $market->name }}</h2>
                <p class="text-sm text-gray-400">Result Time: {{ \Carbon\Carbon::parse($market->result_time)->format('h:i A') }}</p>
            </div>
            <div class="text-right">
                @if($market->results->isNotEmpty())
                    @php $result = $market->results->first(); @endphp
                    <p class="text-2xl font-bold text-green-400 tracking-widest font-mono">
                        {{ $result->open_panna }}-{{ $result->jodi }}-{{ $result->close_panna }}
                    </p>
                @else
                     <p class="text-lg font-semibold text-yellow-400 animate-pulse">Waiting...</p>
                @endif
                <a href="{{ route('market.charts', $market->id) }}" class="text-sm text-cyan-500 hover:underline mt-1 block">View Chart</a>
            </div>
        </div>
    @empty
        <p class="text-center text-gray-400">No active markets found.</p>
    @endforelse
</div>