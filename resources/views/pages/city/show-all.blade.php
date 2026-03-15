@extends('layouts.app')

@section('content')
    <div id="Background"
        class="absolute top-0 h-[250px] w-full rounded-b-[75px] bg-[linear-gradient(180deg,#F2F9E6_0%,#D2EDE4_100%)]">
    </div>

    <div id="TopNav" class="mt-15 relative flex items-center justify-between px-5">
        <a href="#" onclick="goBackOrHome('{{ route('home') }}')"
            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white">
            <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="h-7 w-7" alt="icon">
        </a>
        <p class="font-semibold">All Cities</p>
        <div class="dummy-btn w-12"></div>
    </div>

    <div id="Header" class="mt-4.5 relative px-5">
        <h1 class="text-[28px] font-bold leading-10">Browse All Cities</h1>
        <p class="text-ngekos-grey">Tersedia {{ $cities->count() }} kota</p>
    </div>

    <section id="Cities" class="relative mb-9 mt-5 flex flex-col gap-3 px-5">
        @foreach ($cities as $city)
            <a href="{{ route('city.show', ['slug' => $city->slug]) }}" class="card">
                <div
                    class="flex items-center gap-3 rounded-3xl border border-[#E7EBF0] bg-white px-4 py-3 transition-all duration-300 hover:border-[#91BF77]">
                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full">
                        <img src="{{ asset($city->image ?? 'assets/images/thumbnails/city.png') }}"
                            class="h-full w-full object-cover" alt="city">
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="truncate text-lg font-semibold text-slate-900">{{ $city->name }}</h3>
                        <p class="text-ngekos-grey text-sm">{{ $city->boarding_houses_count ?? 0 }} Kos</p>
                    </div>
                </div>
            </a>
        @endforeach
    </section>

    @include('includes.navigation')
@endsection
