@extends('layouts.app')

@section('content')
    @php
        $totalResults = count($boardingHouses);
    @endphp

    <div id="Background"
        class="absolute top-0 h-[570px] w-full rounded-b-[75px] bg-[linear-gradient(180deg,#F2F9E6_0%,#D2EDE4_100%)]">
    </div>
    <div id="TopNav" class="relative mt-[60px] flex items-center justify-between px-5">
        <a href="#" onclick="goBackOrHome('{{ route('home') }}')"
            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white">
            <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="h-[28px] w-[28px]" alt="icon">
        </a>
        <p class="font-semibold">All Kost</p>
        <div class="dummy-btn w-12"></div>
    </div>
    <div id="Header" class="relative mt-[18px] flex items-center justify-between gap-2 px-5">
        <div class="flex flex-col gap-[6px]">
            <h1 class="text-[32px] font-bold leading-[48px]">Iben Kost</h1>
            <p class="text-ngekos-grey">Recommended for You</p>
        </div>
        <button class="flex shrink-0 flex-col items-center gap-2 rounded-[22px] bg-white p-[10px_20px] text-center">
            <img src="{{ asset('assets/images/icons/star.svg') }}" class="h-6 w-6" alt="icon">
            <p class="text-sm font-bold">Top</p>
        </button>
    </div>
    <div class="relative mt-4 px-5">
        <div class="flex items-center justify-between rounded-2xl border border-[#E6EAF0] bg-white px-4 py-3">
            <div class="flex items-center gap-2">
                <img src="{{ asset('assets/images/icons/result.svg') }}" class="h-5 w-5" alt="icon">
                <p class="text-sm text-slate-600">Kos Tersedia</p>
            </div>
            <span class="rounded-full bg-orange-50 px-3 py-1 text-sm font-semibold text-orange-500">
                {{ number_format($totalResults) }} Kos
            </span>
        </div>
    </div>
    <section id="Result" class="relative mb-36 mt-5 flex flex-col gap-3 px-3">
        @foreach ($boardingHouses as $index => $boardingHouse)
            <a href="{{ route('kos.show', ['slug' => $boardingHouse->slug]) }}"
                onclick="sessionStorage.setItem('backUrl', '{{ route('boarding-house.show-all') }}')" class="card">
                <div
                    class="rounded-3xl border border-[#E7EBF0] bg-white p-3 shadow-[0px_4px_14px_0px_#0000000D] transition-all duration-300 hover:border-[#91BF77]">
                    <div class="flex gap-3">
                        <div class="h-24 w-24 shrink-0 overflow-hidden rounded-[18px] bg-[#D9D9D9]">
                            <img src="{{ asset($boardingHouse->thumbnail ?? 'assets/images/thumbnails/kos-4.png') }}"
                                class="h-full w-full object-cover" alt="thumbnail">
                        </div>

                        <div class="flex min-w-0 flex-1 flex-col justify-between gap-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex min-w-0 flex-1 items-start gap-2">
                                    <h3 class="line-clamp-2 text-base font-semibold leading-5 text-slate-900">
                                        {{ $boardingHouse->name }}
                                    </h3>
                                    @if (($boardingHouse->available_rooms ?? 0) > 0)
                                        <span
                                            class="inline-flex shrink-0 items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold leading-none tracking-normal text-emerald-700">
                                            {{ $boardingHouse->available_rooms }} Rooms Available
                                        </span>
                                    @endif
                                </div>
                                @if (isset($boardingHouse->saw_score))
                                    <div class="rounded-xl bg-orange-50 px-2 py-1 text-right">
                                        <p class="text-base font-bold leading-none text-orange-500">
                                            {{ number_format($boardingHouse->saw_score * 100, 0) }}%</p>
                                        <p class="text-[10px] font-semibold leading-none text-orange-500">Rekomendasi</p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <img src="{{ asset('assets/images/icons/location.svg') }}" class="h-3.5 w-3.5"
                                    alt="lokasi">
                                <span>{{ $boardingHouse->city->name }}</span>
                                @if (isset($boardingHouse->distance))
                                    <span>· {{ number_format((float) $boardingHouse->distance, 1) }} km</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="h-3.5 w-3.5"
                                    alt="kapasitas">
                                <span>{{ $boardingHouse->rooms_sum_capacity ?? 0 }} People</span>
                                @if (!is_null($boardingHouse->testimonials_avg_rating))
                                    <span>· ⭐ {{ number_format((float) $boardingHouse->testimonials_avg_rating, 1) }}
                                        ({{ $boardingHouse->testimonials_count ?? 0 }} Review)
                                    </span>
                                @endif
                            </div>

                            <p class="text-lg font-bold text-orange-500">
                                Rp.{{ number_format($boardingHouse->price, 0, ',', '.') }}<span
                                    class="text-sm font-normal text-slate-500">/bulan</span></p>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </section>
@endsection
