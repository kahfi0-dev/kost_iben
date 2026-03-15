@extends('layouts.app')

@section('content')
    <div id="Background"
        class="pointer-events-none absolute top-0 h-80 w-full overflow-hidden rounded-bl-[100px] bg-[linear-gradient(145deg,#FFF9F3_0%,#F3FAF7_48%,#EAF6FF_100%)]">
        <div class="absolute -left-16 -top-14 h-56 w-56 rounded-full bg-orange-200/35 blur-3xl"></div>
        <div class="absolute right-[-70px] top-[-20px] h-64 w-64 rounded-full bg-sky-200/35 blur-3xl"></div>
        <div class="absolute left-1/3 top-6 h-40 w-40 rounded-full bg-emerald-200/25 blur-3xl"></div>
        <div
            class="absolute inset-0 opacity-30 [background:radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.85),transparent_35%),radial-gradient(circle_at_80%_15%,rgba(255,255,255,0.65),transparent_30%),radial-gradient(circle_at_55%_60%,rgba(255,255,255,0.55),transparent_38%)]">
        </div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white/70 via-white/25 to-transparent"></div>
    </div>
    <div id="TopNav" class="mt-15 relative flex items-center justify-between px-5">
        <div class="flex flex-col gap-1">
            <p>Good day,</p>
            <h1 class="leading-7.5 text-xl font-bold">Explore Cozy Home</h1>
        </div>
        <a href="#" class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white">
            <img src="assets/images/icons/notification.svg" class="h-7 w-7" alt="icon">
        </a>
    </div>

    <div id="Location" class="relative mt-4 px-5 py-5">
        <div class="flex items-center justify-between rounded-full bg-white px-4 py-3 shadow-[0px_6px_18px_0px_#0000000D]">
            <div class="flex items-center gap-2">
                <img src="assets/images/icons/location.svg" class="h-5 w-5" alt="location">
                <p class="text-sm text-slate-600">Active Location :
                    <span id="activeLocationLabel" class="font-semibold text-slate-900">Dili (Default)</span>
                </p>
            </div>
            <button type="button" onclick="openLocationModal()" class="text-sm font-medium text-slate-500">Ubah</button>
        </div>
    </div>

    <section id="Categories" class="relative mt-2 py-4">
        <div class="category-scroll flex gap-5 px-5 pb-2">
            @foreach ($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" class="card shrink-0">
                    <div
                        class="w-28 rounded-3xl border border-transparent bg-white px-3 py-3 text-center shadow-[0px_8px_20px_0px_#0000000D] transition-all duration-200 hover:border-[#91BF77] hover:shadow-lg active:scale-95 active:border-[#91BF77] active:shadow-md">
                        <div class="mx-auto mb-2 h-14 w-14 overflow-hidden rounded-full">
                            <img src="{{ asset($category->image) }}" class="h-full w-full object-cover"
                                alt="{{ $category->name }}"
                                onerror="this.onerror=null;this.src='assets/images/thumbnails/buildings.png';">
                        </div>
                        <h3 class="line-clamp-2 text-sm font-semibold leading-5">{{ $category->name }}</h3>
                        <p class="text-ngekos-grey text-sm">{{ $category->boardingHouses->count() }} Kos</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="Recommendation" class="relative mt-6 flex flex-col gap-3 px-3 py-4">
        <div class="flex items-center justify-between px-2">
            <h2 class="text-xl font-bold leading-tight">Recommended for You</h2>
            <a href="{{ route('boarding-house.show-all') }}">
                <div class="flex items-center gap-2">
                    <span>See all</span>
                    <img src="assets/images/icons/arrow-right.svg" class="flex h-6 w-6 shrink-0" alt="icon">
                </div>
            </a>
        </div>

        <div id="resultsContainer" class="flex flex-col gap-3">
            @foreach ($recommendedBoardingHouse as $boardingHouse)
                <a href="{{ route('kos.show', ['slug' => $boardingHouse->slug]) }}"
                    onclick="sessionStorage.setItem('backUrl', '{{ route('home') }}')" class="card">
                    <div
                        class="rounded-3xl border border-[#E7EBF0] bg-white p-3 shadow-[0px_4px_14px_0px_#0000000D] transition-all duration-300 hover:border-[#91BF77]">
                        <div class="flex items-stretch gap-3">
                            <div
                                class="flex w-28 shrink-0 items-center justify-center self-stretch overflow-hidden rounded-[18px] bg-[#D9D9D9]">
                                <img src="{{ asset($boardingHouse->thumbnail ?? 'assets/images/thumbnails/kos-4.png') }}"
                                    class="h-full w-full object-cover" alt="{{ $boardingHouse->name }}">
                            </div>

                            <div class="flex min-w-0 flex-1 flex-col justify-between gap-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex min-w-0 flex-1 items-start gap-2">
                                        <h3 class="line-clamp-2 text-lg font-semibold leading-6 text-slate-900">
                                            {{ $boardingHouse->name }}
                                        </h3>
                                    </div>
                                </div>

                                <div class="mt-1 flex flex-wrap items-center gap-2">
                                    @php
                                        $gender = $boardingHouse['gender_type'] ?? 'mixed';
                                        $badgeColor =
                                            $gender === 'male'
                                                ? 'bg-blue-100 text-blue-700 border-blue-200'
                                                : ($gender === 'female'
                                                    ? 'bg-pink-100 text-pink-700 border-pink-200'
                                                    : 'bg-green-100 text-green-700 border-green-200');
                                        $icon = $gender === 'male' ? '♂' : ($gender === 'female' ? '♀' : '⚥');
                                        $label =
                                            $gender === 'male' ? 'Male' : ($gender === 'female' ? 'Female' : 'Mixed');
                                    @endphp
                                    <span
                                        class="{{ $badgeColor }} inline-flex items-center gap-1 rounded-full border px-2 py-0.5 align-middle text-[11px] font-medium">
                                        <span class="text-[12px]">{{ $icon }}</span> {{ $label }}
                                    </span>
                                    @if (($boardingHouse->available_rooms ?? 0) > 0)
                                        <span
                                            class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1.5 align-middle text-[11px] font-semibold leading-none tracking-normal text-emerald-700">
                                            {{ $boardingHouse->available_rooms }} Rooms Available
                                        </span>
                                    @endif
                                </div>

                                <hr class="my-1.5 border-0 border-t border-slate-200/80">

                                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                                    <img src="assets/images/icons/location.svg" class="h-3.5 w-3.5" alt="lokasi">
                                    <span>{{ $boardingHouse->city->name }}</span>
                                    @if (isset($boardingHouse->distance))
                                        <span>· {{ number_format((float) $boardingHouse->distance, 1) }} km</span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                                    <img src="assets/images/icons/profile-2user.svg" class="h-3.5 w-3.5" alt="kapasitas">
                                    <span>{{ $boardingHouse->rooms_sum_capacity ?? 0 }} People</span>
                                    @if (!is_null($boardingHouse->testimonials_avg_rating))
                                        <span>· ⭐
                                            {{ number_format((float) $boardingHouse->testimonials_avg_rating, 1) }}
                                            ({{ $boardingHouse->testimonials_count ?? 0 }} Review)
                                        </span>
                                    @endif
                                </div>

                                <hr class="my-1.5 border-0 border-t border-slate-200/80">

                                <div class="flex items-center justify-between">
                                    <p class="whitespace-nowrap text-xl font-bold text-orange-500">
                                        Rp.{{ number_format($boardingHouse->price, 0, ',', '.') }}<span
                                            class="text-sm font-normal text-slate-500">/month</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
        </div>
    </section>

    <section id="Cities" class="mt-7.5 flex flex-col gap-4 bg-[#F5F6F8] p-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold leading-tight">Browse Cities</h2>
            <a href="{{ route('city.show-all') }}">
                <div class="flex items-center gap-2">
                    <span>See all</span>
                    <img src="assets/images/icons/arrow-right.svg" class="flex h-6 w-6 shrink-0" alt="icon">
                </div>
            </a>
        </div>
        <div class="grid grid-cols-2 gap-4">
            @foreach ($cities as $city)
                <a href="{{ route('city.show', ['slug' => $city->slug]) }}" class="card">
                    <div
                        class="flex items-center gap-3 overflow-hidden rounded-[22px] border border-white bg-white p-2.5 transition-all duration-300 hover:border-[#91BF77]">
                        <div
                            class="h-13.75 w-13.75 flex shrink-0 overflow-hidden rounded-full border-4 border-white ring-1 ring-[#F1F2F6]">
                            <img src="{{ asset($city->image) }}" class="h-full w-full object-cover"
                                alt="{{ $city->name }}">
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <h3 class="font-semibold">{{ $city->name }}</h3>
                            <p class="text-ngekos-grey text-sm">{{ $city->boarding_houses_count }} Kos</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="Best" class="flex flex-col gap-4">
        <div class="flex items-center justify-between px-5 py-4">
            <h2 class="text-xl font-bold leading-tight">All Great Kos</h2>
            <a href="#">
                <div class="flex items-center gap-2">
                    <span>See all</span>
                    <img src="assets/images/icons/arrow-right.svg" class="flex h-6 w-6 shrink-0" alt="icon">
                </div>
            </a>
        </div>
        <div class="category-scroll flex gap-3 px-5 pb-2">
            @foreach ($bestByRating as $bestHouse)
                <div class="swiper-slide w-fit!">
                    <a href="{{ route('kos.show', $bestHouse->slug) }}"
                        onclick="sessionStorage.setItem('backUrl', '{{ route('home') }}')" class="card">
                        <div
                            class="flex w-[270px] shrink-0 flex-col gap-2 rounded-[30px] border border-[#F1F2F6] p-3 transition-all duration-300 hover:border-[#91BF77]">
                            <div class="h-[160px] w-full shrink-0 overflow-hidden rounded-[25px] bg-[#D9D9D9]">
                                <img src="{{ asset($bestHouse->thumbnail ?? 'assets/images/thumbnails/kos-1.png') }}"
                                    class="h-full w-full object-cover" alt="{{ $bestHouse->name }}">
                            </div>
                            <div class="flex flex-col gap-2">
                                <h3 class="line-clamp-2 text-lg font-semibold leading-tight">
                                    {{ $bestHouse->name }}</h3>
                                <hr class="border-[#F1F2F6]">
                                <div class="flex items-center gap-1.5">
                                    <img src="assets/images/icons/location.svg" class="flex h-5 w-5 shrink-0"
                                        alt="icon">
                                    <p class="text-ngekos-grey text-sm leading-tight">
                                        {{ $bestHouse->city->name ?? 'Kota' }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <img src="assets/images/icons/3dcube.svg" class="flex h-5 w-5 shrink-0"
                                        alt="icon">
                                    <p class="text-ngekos-grey text-sm leading-tight">
                                        {{ $bestHouse->category->name ?? 'Boarding House' }}</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <img src="assets/images/icons/profile-2user.svg" class="flex h-5 w-5 shrink-0"
                                        alt="icon">
                                    <p class="text-ngekos-grey text-sm leading-tight">
                                        {{ $bestHouse->rooms_sum_capacity ?? '0' }} People
                                    </p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <img src="assets/images/icons/star.svg" class="flex h-5 w-5 shrink-0" alt="icon">
                                    <p class="text-ngekos-grey text-sm leading-tight">
                                        {{ number_format((float) $bestHouse->testimonials_avg_rating, 1) }}
                                        ({{ $bestHouse->testimonials_count ?? 0 }} Review)
                                    </p>
                                </div>
                                <hr class="border-[#F1F2F6]">
                                <p class="text-ngekos-orange text-lg font-semibold">
                                    Rp.{{ number_format($bestHouse->price, 0, ',', '.') }}<span
                                        class="text-ngekos-grey text-sm font-normal">/month</span></p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
    @include('includes.navigation')
@endsection
