<h2 class="text-3xl font-black text-[#063672] mb-4">NEXT MATCH</h2>
                
@if(count($matches) > 0)
    @php $nextMatch = $matches[0]; @endphp
    
    <div class="flex flex-col md:flex-row bg-white border border-gray-200 rounded-xl overflow-hidden shadow-lg mb-10 relative">
        <div class="absolute left-0 top-0 bottom-0 w-2 arsenal-red"></div>
        
        <!-- Kolom Kiri: Gambar Cover -->
        <div class="w-full md:w-1/3 bg-gray-200">
            <!-- Bisa diganti dengan gambar Emirates Stadium atau pemain Arsenal -->
            <img src={{ asset('images/arsenal.jpg') }} alt="Players" class="object-cover h-full w-full">
        </div>
        
        <!-- Kolom Kanan: Detail Jadwal (dengan logo yang baru ditambah) -->
        <div class="w-full md:w-2/3 p-6 flex flex-col justify-center items-center">
            
            <!-- Logo dan Nama Kompetisi -->
            <div class="flex items-center gap-2 mb-2">
                @if(isset($nextMatch['competition']['emblem']))
                    <img src="{{ $nextMatch['competition']['emblem'] }}" class="w-5 h-5 object-contain" alt="Competition Logo">
                @endif
                <p class="text-sm font-bold text-gray-500">{{ $nextMatch['competition']['name'] }}</p>
            </div>

            <!-- Tim Kandang VS Tim Tandang beserta Logonya -->
            <div class="flex items-center space-x-4 mb-4">
                <!-- Home Team -->
                <div class="flex flex-col items-center">
                    <img src="{{ $nextMatch['homeTeam']['crest'] }}" class="w-12 h-12 object-contain mb-1" alt="Home">
                    <span class="text-lg font-bold text-center">{{ $nextMatch['homeTeam']['shortName'] }}</span>
                </div>

                <span class="text-xs font-bold bg-gray-200 px-2 py-1 rounded">VS</span>

                <!-- Away Team -->
                <div class="flex flex-col items-center">
                    <img src="{{ $nextMatch['awayTeam']['crest'] }}" class="w-12 h-12 object-contain mb-1" alt="Away">
                    <span class="text-lg font-bold text-center">{{ $nextMatch['awayTeam']['shortName'] }}</span>
                </div>
            </div>

            <p class="text-sm font-bold text-[#063672]">
                {{ \Carbon\Carbon::parse($nextMatch['utcDate'])->setTimezone('Asia/Makassar')->translatedFormat('d M Y - H:i') }} WITA
            </p>
        </div>
    </div>
@else
    <div class="bg-white p-6 rounded-xl shadow-md">
        <p class="text-center text-gray-500 font-bold">Jadwal pertandingan belum tersedia saat ini.</p>
    </div>
@endif