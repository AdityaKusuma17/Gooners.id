@extends('layouts.master.blade')

@section('content')
<!-- Latar Belakang Biru -->
<div class="absolute left-0 right-0 h-72 bg-[#063672] -z-10"></div>

<!-- Container Utama -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-24 relative z-10">
    
    <!-- Kotak Putih Konten -->
    <div class="bg-white rounded-2xl shadow-2xl p-8 sm:p-10 min-h-screen border border-gray-100">
        
        <!-- Header Halaman -->
        <div class="mb-8 border-b border-gray-100 pb-6">
            <h1 class="text-4xl md:text-5xl font-black text-[#063672] uppercase tracking-wider">First Team Squad</h1>
            <p class="text-gray-500 font-medium text-lg mt-2 tracking-wide">Season 2023 - 2026</p>
        </div>

        <!-- Navigasi Filter & Sort -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4">
            <div class="flex flex-wrap items-center gap-3 text-sm font-bold uppercase tracking-wider text-gray-400">
                <a href="#" class="text-[#063672] border-b-2 border-[#063672] pb-1 flex items-center">
                    All Squad <span class="text-gray-400 text-[10px] font-normal lowercase ml-1.5">(active)</span>
                </a>
                <span class="text-gray-300 px-1">|</span>
                <a href="#" class="hover:text-gray-800 transition">Goalkeepers</a>
                <span class="text-gray-300 px-1">|</span>
                <a href="#" class="hover:text-gray-800 transition">Defenders</a>
                <span class="text-gray-300 px-1">|</span>
                <a href="#" class="hover:text-gray-800 transition">Midfielders</a>
                <span class="text-gray-300 px-1">|</span>
                <a href="#" class="hover:text-gray-800 transition">Forwards</a>
            </div>

            <div class="mt-4 md:mt-0 flex items-center gap-3 text-sm text-gray-600">
                <span class="font-medium">Sort By:</span>
                <select class="bg-white border border-gray-200 text-gray-800 py-1.5 px-4 rounded-lg focus:outline-none focus:border-[#063672] focus:ring-1 focus:ring-[#063672] font-semibold cursor-pointer">
                    <option>Position</option>
                    <option>Number</option>
                    <option>Name</option>
                </select>
            </div>
        </div>

        <!-- Area Looping Kategori Posisi -->
        @php
            $allPositions = [
                'Goalkeepers' => $goalkeepers,
                'Defenders'   => $defenders,
                'Midfielders' => $midfielders,
                'Forwards'    => $forwards
            ];
        @endphp

        @foreach($allPositions as $positionName => $players)
            @if($players->count() > 0)
            <div class="mb-12">
                <!-- Judul Posisi -->
                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-widest border-l-8 border-[#063672] pl-4 mb-6">
                    {{ $positionName }}
                </h2>

                <!-- Grid Kartu Pemain -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    
                    @foreach($players as $player)
                        @php
                            // Memecah nama
                            $nameParts = explode(' ', $player['name']);
                            $lastName = array_pop($nameParts);
                            $firstName = implode(' ', $nameParts);
                            
                            // Logika Inisial
                            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                            if (empty($firstName)) {
                                $initials = strtoupper(substr($lastName, 0, 2));
                            }

                            // --- LOGIKA CEK FOTO ---
                            // Format: bukayo-saka.png
                            $imageName = \Illuminate\Support\Str::slug($player['name']) . '.png';
                            $hasPhoto = file_exists(public_path('images/players/' . $imageName));
                        @endphp

                        <div class="bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-lg transition-shadow duration-300 group flex flex-col h-full">
                            
                            <!-- Area Foto (Otomatis Foto Asli atau Inisial) -->
                            <div class="h-56 bg-[#f0f2f5] flex justify-center {{ $hasPhoto ? 'items-end' : 'items-center' }} relative overflow-hidden group-hover:bg-gray-200 transition-colors duration-300">
                                
                                @if($hasPhoto)
                                    <!-- Muncul Jika File Foto Ada di public/images/players/ -->
                                    <img src="{{ asset('images/players/' . $imageName) }}" alt="{{ $player['name'] }}" class="h-[90%] object-contain object-bottom drop-shadow-xl group-hover:scale-105 transition-transform duration-300 z-10 relative">
                                @else
                                    <!-- Muncul Jika File Foto Belum Ada (Inisial) -->
                                    <div class="h-32 w-32 rounded-full border-4 border-white shadow-md bg-[#063672] flex items-center justify-center group-hover:scale-110 transition-transform duration-300 z-10 relative">
                                        <span class="text-4xl font-black text-white tracking-widest">{{ $initials }}</span>
                                    </div>
                                @endif
                                
                                <!-- Watermark Nomor Punggung -->
                                <span class="absolute -bottom-4 -right-2 text-9xl font-black text-gray-300/50 group-hover:text-gray-400/50 transition-colors duration-300 pointer-events-none">
                                    {{ $player['shirtNumber'] ?? '' }}
                                </span>
                            </div>
                            
                            <!-- Area Teks -->
                            <div class="p-5 border-t border-gray-100 flex-grow flex flex-col justify-between z-10 bg-white">
                                <div>
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="max-w-[70%]">
                                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-0.5 truncate">{{ $firstName ?: 'Squad' }}</p>
                                            <h3 class="text-2xl font-black text-[#063672] uppercase leading-none break-words group-hover:text-red-600 transition-colors duration-300">{{ $lastName }}</h3>
                                        </div>
                                        <div class="text-4xl font-black text-gray-200 leading-none">{{ $player['shirtNumber'] ?? '-' }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center text-xs font-semibold mt-4 pt-4 border-t border-gray-50">
                                    <div class="flex items-center gap-2 text-gray-600 uppercase tracking-wide">
                                        {{ $player['nationality'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            @endif
        @endforeach

    </div>
</div>
@endsection