@extends('layouts.master.blade')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 flex flex-col lg:flex-row gap-8">
            
    <!-- Kolom Kiri -->
    <div class="w-full lg:w-2/3">
        @include('components.next-match.blade')
        @include('components.schedule-table.blade')
    </div>

    <!-- Kolom Kanan -->
    <div class="w-full lg:w-1/3">
        @include('layouts.sidebar.blade')
    </div>

</div>
@endsection