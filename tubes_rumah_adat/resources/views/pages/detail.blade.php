@extends('layouts.app')

@section('title', $house['name'] . ' | Rumah Adat Sumatera Utara')

@section('content')

@php
    $relations = array_values(array_filter([
        ['label' => 'Suku', 'values' => $house['suku'] ?? [$house['tribe']], 'filterKey' => 'suku'],
        ['label' => 'Wilayah', 'values' => $house['wilayah'] ?? [$house['region']], 'filterKey' => 'wilayah'],
        ['label' => 'Bahasa Daerah', 'values' => $house['bahasa'] ?? [], 'filterKey' => 'bahasa'],
        ['label' => 'Marga Terkait', 'values' => $house['marga'] ?? [], 'filterKey' => 'marga'],
        ['label' => 'Tradisi Budaya', 'values' => $house['tradisi'] ?? [], 'filterKey' => 'tradisi'],
        ['label' => 'Ornamen Khas', 'values' => $house['ornamen'] ?? [], 'filterKey' => 'ornamen'],
    ], static fn (array $item): bool => $item['values'] !== []));

    $identityFields = array_values(array_filter([
        ['label' => 'Nama Rumah Adat', 'value' => $house['name'] ?? '', 'strong' => true],
        ['label' => 'Suku', 'value' => $house['tribe'] ?? '', 'strong' => true],
        ['label' => 'Wilayah Asal', 'value' => $house['region'] ?? '', 'strong' => true],
        [
            'label' => 'Nama Alternatif',
            'value' => ! empty($house['namaAlternatif']) ? $house['namaAlternatif'] : ($house['tag'] ?? ''),
            'strong' => true,
        ],
        ['label' => 'Bentuk Atap', 'value' => $house['bentukAtap'] ?? '', 'strong' => false],
        ['label' => 'Bahan Bangunan', 'value' => $house['bahanBangunan'] ?? '', 'strong' => false],
    ], static fn (array $field): bool => trim((string) $field['value']) !== ''));

    $overviewSections = array_filter([
        'Sejarah & Latar Belakang' => $house['sejarah'] ?? '',
        'Fungsi Sosial & Adat' => $house['fungsi'] ?? '',
        'Ciri Arsitektur' => $house['ciriArsitektur'] ?? '',
        'Makna Filosofis' => $house['maknaFilosofis'] ?? '',
    ], static fn (string $val): bool => trim($val) !== '');

    if ($overviewSections === []) {
        $overviewSections = ['Deskripsi Budaya' => $house['description'] ?? '-'];
    }
@endphp

{{-- =====================================================
     1. HERO SECTION
===================================================== --}}
<section class="relative overflow-hidden bg-slate-950 px-6 py-16 text-white md:py-24">

    @if (! empty($house['image']))
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <img
                src="{{ $house['image'] }}"
                alt=""
                class="h-full w-full scale-110 object-cover blur-md"
                onerror="this.style.display='none'"
            >
        </div>
    @endif

    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-900/70 to-slate-950/85" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-7xl">

        {{-- BREADCRUMB --}}
        <nav aria-label="Breadcrumb" class="mb-10 flex flex-wrap items-center gap-2 text-xs text-white/70">
            <a href="{{ route('home') }}" class="transition hover:text-[#FFA586]">
                Beranda
            </a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('search') }}" class="transition hover:text-[#FFA586]">
                Jelajahi
            </a>

            <span aria-hidden="true">/</span>

            <span class="font-medium text-[#FFA586]">
                {{ $house['name'] }}
            </span>
        </nav>

        <div class="grid items-end gap-10 lg:grid-cols-[1fr_300px]">

            <div class="max-w-4xl">

                <h1 class="text-4xl font-bold leading-tight tracking-tight text-white md:text-6xl">
                    {{ $house['name'] }}
                </h1>

                @if (! empty($house['description']))
                    <p class="mt-5 max-w-3xl text-base leading-relaxed text-white/80 md:text-lg">
                        {{ $house['description'] }}
                    </p>
                @endif

                <div class="mt-7 flex flex-wrap gap-3">

                    @if (! empty($house['tribe']))
                        <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-medium text-white backdrop-blur-sm">
                            {{ $house['tribe'] }}
                        </span>
                    @endif

                    @if (! empty($house['region']))
                        <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-medium text-white backdrop-blur-sm">
                            {{ $house['region'] }}
                        </span>
                    @endif

                </div>

            </div>

            {{-- HERO SIDE CARD --}}
            <div class="hidden rounded-2xl border border-white/15 bg-slate-950/55 p-5 backdrop-blur-md lg:block">

                @if (! empty($house['hasCustomImage']) && ! empty($house['image']))
                    <div class="mb-4 overflow-hidden rounded-xl border border-white/10">
                        <img
                            src="{{ $house['image'] }}"
                            alt="{{ $house['name'] }}"
                            class="h-44 w-full object-cover"
                            onerror="this.parentElement.style.display='none'"
                        >
                    </div>
                @endif

                @if (! empty($house['tag']))
                    <p class="text-base font-semibold text-white">
                        {{ $house['tag'] }}
                    </p>
                @endif

                <p class="mt-2 text-xs leading-relaxed text-white/70">
                    Arsip arsitektur dan warisan budaya rumah adat Sumatera Utara.
                </p>

            </div>

        </div>

        <div class="mt-12 flex items-center justify-between border-t border-white/15 pt-5">

            <span class="text-xs font-medium text-white/65">
                Ensiklopedia Arsitektur Nusantara
            </span>

            <a href="{{ route('search') }}"
               class="text-sm font-medium text-[#FFA586] transition hover:text-white">
                &larr; Kembali ke Jelajahi
            </a>

        </div>

    </div>

</section>


{{-- =====================================================
     2. MAIN CONTENT
===================================================== --}}
<section class="mx-auto max-w-7xl px-6 py-14 md:py-16">

    <div class="grid gap-8 lg:grid-cols-[1fr_350px]">

        {{-- LEFT CONTENT --}}
        <div class="space-y-8">

            {{-- IDENTITY SPECIFICATIONS --}}
            <div class="rounded-2xl border border-stone-200 bg-white p-7 md:p-10">

                <h2 class="text-2xl font-bold text-[#192235] md:text-3xl">
                    Identitas Rumah Adat
                </h2>

                <dl class="mt-8 grid gap-x-8 gap-y-6 border-t border-stone-200 pt-7 sm:grid-cols-2">
                    @foreach ($identityFields as $field)
                        <div class="border-l-2 border-[#991B1B]/30 pl-4">
                            <dt class="text-xs font-medium text-stone-500">
                                {{ $field['label'] }}
                            </dt>

                            <dd class="mt-1.5 {{ $field['strong'] ? 'text-base font-bold text-[#192235]' : 'text-sm font-medium leading-relaxed text-[#384358]' }}">
                                {{ $field['value'] }}
                            </dd>
                        </div>
                    @endforeach
                </dl>

            </div>


            {{-- CULTURAL OVERVIEW --}}
            <div class="rounded-2xl border border-stone-200 bg-white p-7 md:p-10">

                <h2 class="text-2xl font-bold text-[#192235] md:text-3xl">
                    Mengenal {{ $house['name'] }}
                </h2>

                <div class="mt-6 divide-y divide-stone-200">
                    @foreach ($overviewSections as $heading => $bodyText)
                        <div class="py-6 first:pt-2 last:pb-2">
                            <h3 class="text-base font-bold text-[#192235]">
                                {{ $heading }}
                            </h3>

                            <p class="mt-2.5 text-sm leading-7 text-[#384358] md:text-[15px]">
                                {{ $bodyText }}
                            </p>
                        </div>
                    @endforeach
                </div>

                @if (! empty($house['referensi']))
                    <footer class="mt-6 border-t border-stone-200 pt-4 text-xs leading-relaxed text-stone-500">
                        <span class="font-semibold text-stone-700">Referensi:</span>
                        {{ $house['referensi'] }}
                    </footer>
                @endif

            </div>

        </div>


        {{-- RIGHT SIDEBAR --}}
        <aside class="space-y-8">

            {{-- CULTURAL RELATIONS --}}
            @if ($relations !== [])
                <div class="rounded-2xl border border-stone-200 bg-white p-7">

                    <h2 class="text-xl font-bold text-[#192235]">
                        Keterkaitan Budaya
                    </h2>

                    <div class="mt-5 divide-y divide-stone-200">

                        @foreach ($relations as $relation)
                            <div class="py-4 first:pt-0 last:pb-0">
                                <p class="text-xs font-medium text-stone-500">
                                    {{ $relation['label'] }}
                                </p>

                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    @foreach ($relation['values'] as $val)
                                        <a href="{{ route('search', [$relation['filterKey'] => [$val]]) }}"
                                           class="rounded-full border border-stone-200 bg-[#FFF9F5] px-3 py-1 text-xs font-medium text-[#561A2E] transition hover:border-[#991B1B] hover:bg-[#991B1B] hover:text-white">
                                            {{ $val }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>
            @endif


            {{-- RELATION SUMMARY CARD --}}
            <div class="overflow-hidden rounded-2xl bg-[#192235] p-7 text-white">

                <h2 class="text-xl font-bold">
                    Relasi Antarentitas
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-white/70">
                    Keterhubungan langsung antara rumah adat, suku, wilayah, dan unsur budaya pendukung.
                </p>

                <div class="mt-6 flex flex-col items-center">

                    <div class="w-full rounded-xl border border-[#FFA586]/40 bg-[#561A2E] p-3.5 text-center">
                        <p class="text-[11px] font-medium text-[#FFA586]">
                            Rumah Adat
                        </p>
                        <p class="mt-1 text-sm font-bold">
                            {{ $house['name'] }}
                        </p>
                    </div>

                    <div class="h-5 w-px bg-white/25"></div>

                    <div class="w-full rounded-xl border border-white/15 bg-white/10 p-3.5 text-center">
                        <p class="text-[11px] font-medium text-[#FFA586]">
                            Suku
                        </p>
                        <p class="mt-1 text-sm font-bold">
                            {{ $house['tribe'] }}
                        </p>
                    </div>

                    <div class="h-5 w-px bg-white/25"></div>

                    <div class="w-full rounded-xl border border-white/15 bg-white/10 p-3.5 text-center">
                        <p class="text-[11px] font-medium text-[#FFA586]">
                            Wilayah
                        </p>
                        <p class="mt-1 text-sm font-bold">
                            {{ $house['region'] }}
                        </p>
                    </div>

                </div>

                <div class="mt-5 grid grid-cols-2 gap-2 text-center text-xs">
                    <div class="rounded-xl bg-white/5 p-3">
                        <p class="text-white/60">Marga</p>
                        <p class="mt-1 font-bold text-[#FFA586]">{{ count($house['marga'] ?? []) }}</p>
                    </div>
                    <div class="rounded-xl bg-white/5 p-3">
                        <p class="text-white/60">Tradisi</p>
                        <p class="mt-1 font-bold text-[#FFA586]">{{ count($house['tradisi'] ?? []) }}</p>
                    </div>
                    <div class="rounded-xl bg-white/5 p-3">
                        <p class="text-white/60">Ornamen</p>
                        <p class="mt-1 font-bold text-[#FFA586]">{{ count($house['ornamen'] ?? []) }}</p>
                    </div>
                    <div class="rounded-xl bg-white/5 p-3">
                        <p class="text-white/60">Bahasa</p>
                        <p class="mt-1 font-bold text-[#FFA586]">{{ count($house['bahasa'] ?? []) }}</p>
                    </div>
                </div>

                <a href="{{ route('graph', ['focus' => $house['slug']]) }}"
                   class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-[#B51A28] px-4 py-3 text-xs font-semibold text-white transition hover:bg-[#FFA586] hover:text-[#192235]">
                    Lihat Peta Relasi di Graf →
                </a>

            </div>

        </aside>

    </div>


    {{-- =================================================
         3. RELATED HOUSES
    ================================================= --}}
    <section class="mt-12 rounded-2xl border border-stone-200 bg-white p-7 md:p-10">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h2 class="text-2xl font-bold text-[#192235] md:text-3xl">
                Rumah Adat Terkait
            </h2>

            <a href="{{ route('graph', ['focus' => $house['slug']]) }}"
               class="inline-flex w-fit items-center gap-2 rounded-xl border border-stone-200 bg-[#FFF9F5] px-4 py-2.5 text-xs font-semibold text-[#561A2E] transition hover:border-[#991B1B] hover:bg-[#991B1B] hover:text-white">
                Lihat Semua di Graf →
            </a>
        </div>

        @if (! empty($relatedHouses))
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedHouses as $related)
                    @php
                        $cleanTags = [];
                        foreach (array_slice($related['relatedReasons'] ?? [], 0, 3) as $reason) {
                            $tagText = str_contains($reason, ': ')
                                ? trim(substr($reason, strpos($reason, ': ') + 2))
                                : trim($reason);

                            if ($tagText !== '' && ! in_array($tagText, $cleanTags, true)) {
                                $cleanTags[] = $tagText;
                            }
                        }
                    @endphp

                    <article class="group relative flex cursor-pointer flex-col justify-between overflow-hidden rounded-xl border border-stone-200 bg-[#FFF9F5] p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#991B1B]/40 hover:bg-white hover:shadow-md">
                        <div>
                            @if (! empty($related['hasCustomImage']) && ! empty($related['image']))
                                <div class="mb-4 overflow-hidden rounded-lg border border-stone-200/80">
                                    <img
                                        src="{{ $related['image'] }}"
                                        alt=""
                                        aria-hidden="true"
                                        class="h-32 w-full object-cover transition duration-300 group-hover:scale-105"
                                        onerror="this.parentElement.style.display='none'"
                                    >
                                </div>
                            @endif

                            <h3 class="text-lg font-bold leading-snug text-[#192235] transition group-hover:text-[#991B1B]">
                                <a href="{{ route('detail', ['slug' => $related['slug']]) }}"
                                   class="after:absolute after:inset-0 focus:outline-none">
                                    {{ $related['name'] }}
                                </a>
                            </h3>

                            <div class="mt-3 space-y-1.5 text-xs text-[#384358]">
                                @if (! empty($related['tribe']))
                                    <p class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <span>{{ $related['tribe'] }}</span>
                                    </p>
                                @endif

                                @if (! empty($related['region']))
                                    <p class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z" />
                                            <circle cx="12" cy="11" r="2.25" />
                                        </svg>
                                        <span>{{ $related['region'] }}</span>
                                    </p>
                                @endif
                            </div>

                            @if ($cleanTags !== [])
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($cleanTags as $tagText)
                                        <span class="rounded-md border border-stone-200 bg-white px-2.5 py-1 text-[11px] font-medium text-[#561A2E]">
                                            {{ $tagText }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 border-t border-stone-200/80 pt-3">
                            <span class="inline-flex items-center text-xs font-semibold text-[#991B1B] transition group-hover:translate-x-0.5">
                                Lihat Detail →
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-7 rounded-xl border border-dashed border-stone-200 bg-[#FFF9F5] px-6 py-10 text-center">
                <p class="text-sm font-semibold text-[#192235]">
                    Belum ada rekomendasi rumah adat terkait yang ditemukan.
                </p>
                <p class="mt-1.5 text-xs text-stone-500">
                    Entitas ini belum memiliki kesamaan unsur budaya dengan rumah adat lain saat ini.
                </p>
            </div>
        @endif

    </section>


    {{-- =================================================
         4. BOTTOM NAVIGATION
    ================================================= --}}
    <div class="mt-12 flex flex-col items-center justify-between gap-5 border-t border-stone-200 pt-8 sm:flex-row">

        <a href="{{ route('search') }}"
           class="inline-flex items-center gap-3 text-sm font-semibold text-[#384358] transition hover:text-[#991B1B]">

            <span class="flex h-10 w-10 items-center justify-center rounded-full border border-stone-200">
                &larr;
            </span>

            Kembali ke Hasil Pencarian

        </a>

        <a href="{{ route('home') }}"
           class="rounded-xl bg-[#991B1B] px-7 py-3 font-semibold text-white transition hover:bg-[#561A2E]">
            Kembali ke Beranda
        </a>

    </div>

</section>

@endsection
