<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal - Matches</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .arsenal-red { background-color: #EF0107; }
        .arsenal-blue { background-color: #063672; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
<nav class="arsenal-red text-white h-20 px-10 flex justify-between items-center">
    
    <!-- Bagian Logo dikunci tingginya -->
    <a href="/" class="flex items-center h-full">
    <!-- Tambahkan h-20, scale-150, dan origin-left -->
    <img src="{{ asset('images/logo.png') }}" alt="Logo Arsenal" class="h-20 w-auto object-contain transform scale-150 origin-left">
    <span class="text-2xl font-black tracking-widest ml-12">Gooners.Id</span>
    </a>
    </a>

    <!-- Bagian Menu -->
    <div class="space-x-6 font-bold text-sm">
        <a href="{{ url('/') }}" class="hover:text-red-400">HOME</a>
        <a href="#" class="hover:text-red-400">NEWS</a>
        <a href="#" class="text-red-500 border-b-2 border-red-500 pb-1">MATCHES</a>
        <a href="/teams/index" class="hover:text-red-400">SQUAD</a>
    </div>
</nav>

    <!-- Background Aksen Merah -->
    <div class="arsenal-blue h-40 absolute w-full -z-10"></div>

    <!-- Tempat Konten Utama Disisipkan -->
    <div class="max-w-7xl mx-auto pt-10 px-4">
        @yield('content')
    </div>

</body>
</html>