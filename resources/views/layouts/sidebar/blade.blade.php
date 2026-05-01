<div class="space-y-6">
    <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-md">
        <h3 class="font-black text-[#063672] text-center border-b pb-3 mb-3 uppercase tracking-wider">Premier League Table</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-gray-400 border-b">
                        <th class="py-2 text-left">POS</th>
                        <th class="py-2 text-left">CLUB</th>
                        <th class="py-2 text-center">W</th>
                        <th class="py-2 text-center">PTS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($standings as $team)
                    <tr class="border-b last:border-0 {{ $team['team']['shortName'] == 'Arsenal' ? 'bg-red-50 font-bold' : '' }}">
                        <td class="py-3">{{ $team['position'] }}</td>
                        <td class="py-3 flex items-center gap-2">
                            <img src="{{ $team['team']['crest'] }}" class="w-4 h-4 object-contain" alt="crest">
                            {{ $team['team']['shortName'] }}
                        </td>
                        <td class="py-3 text-center">{{ $team['won'] }}</td>
                        <td class="py-3 text-center font-black">{{ $team['points'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-red-500">Data klasemen gagal dimuat / API Limit</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-center">
            <a href="#" class="text-[10px] font-bold text-red-600 hover:underline">VIEW FULL TABLE</a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-md">
        <img src="https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=500&q=80" alt="Stadium" class="w-full h-32 object-cover">
        <div class="p-4">
            <h4 class="font-bold text-sm text-[#063672]">Arsenal preparing for the next big clash at Emirates</h4>
        </div>
    </div>
</div>