<h2 class="text-2xl font-black text-[#063672] mb-4">FULL SCHEDULE</h2>
<div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase bg-gray-50 border-b-2 border-gray-200">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Opponent</th>
                <th class="px-4 py-3">Location</th>
                <th class="px-4 py-3">Competition</th>
            </tr>
        </thead>
        <tbody>
            @foreach(array_slice($matches, 1) as $match)
            <tr class="border-b hover:bg-gray-50 transition">
                
                <!-- Kolom Tanggal -->
                <td class="px-4 py-3 font-bold text-gray-600">
                    {{ \Carbon\Carbon::parse($match['utcDate'])->setTimezone('Asia/Makassar')->translatedFormat('d M Y') }}
                </td>
                
                <!-- Kolom Lawan (Opponent) + Logo -->
                <td class="px-4 py-3 font-bold">
                    <div class="flex items-center gap-3">
                        <!-- Logika penentu logo lawan -->
                        <img src="{{ $match['homeTeam']['shortName'] == 'Arsenal' ? $match['awayTeam']['crest'] : $match['homeTeam']['crest'] }}" class="w-6 h-6 object-contain" alt="Crest">
                        
                        <!-- Logika penentu nama lawan -->
                        <span>{{ $match['homeTeam']['shortName'] == 'Arsenal' ? $match['awayTeam']['shortName'] : $match['homeTeam']['shortName'] }}</span>
                    </div>
                </td>
                
                <!-- Kolom Lokasi (Home/Away) -->
                <td class="px-4 py-3">
                    {{ $match['homeTeam']['shortName'] == 'Arsenal' ? 'Home' : 'Away' }}
                </td>
                
                <!-- Kolom Kompetisi + Logo -->
                <td class="px-4 py-3 text-gray-500">
                    <div class="flex items-center gap-2">
                        @if(isset($match['competition']['emblem']))
                            <img src="{{ $match['competition']['emblem'] }}" class="w-5 h-5 object-contain" alt="Emblem">
                        @endif
                        <span>{{ $match['competition']['name'] }}</span>
                    </div>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>