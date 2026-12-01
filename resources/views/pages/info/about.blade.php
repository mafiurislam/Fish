@extends('layouts.app')

@section('title', 'About NKD Aquatic Fish (N.K.D Aquatic Fish) — Aquarium & Live Fish Store in Alipurduar')
@section('meta_description', 'Learn about NKD Aquatic Fish (N.K.D Aquatic Fish), founded by Nilkumar Das in Alipurduar, West Bengal (736207). 14-day quarantined live aquatic fish & aquarium pets delivered across India.')
@section('meta_keywords', 'About NKD Aquatic Fish, N.K.D Aquatic Fish Alipurduar, Nilkumar Das Aquatic Fish, Aquarium Shop West Bengal, Live Fish Store India')
@section('canonical_url', route('page.about'))

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'name' => 'About NKD Aquatic Fish (N.K.D Aquatic Fish)',
        'url' => route('page.about'),
        'mainEntity' => ['@id' => rtrim(url('/'), '/') . '/#organization'],
    ]) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema([
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'About NKD Aquatic Fish', 'url' => route('page.about')],
    ])) !!}</script>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

    <div class="text-center space-y-3">
        <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-emerald-500 shadow-xl">
        <div>
            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full">
                Our Mission & Roots • Alipurduar
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 font-heading mt-2">Ethically Bred Healthy Fish Directly to Your Aquarium</h1>
            <p class="text-slate-600 text-sm max-w-2xl mx-auto leading-relaxed mt-2">
                N.K.D Aquatic Fish, founded by Nilkumar Das in Alipurduar (Pin 736207), was built with a deep passion for aquaculture: delivering quarantined, vibrant, disease-free live fish, show bettas, exotic channa, fancy goldfish, and aquatic treasures directly to hobbyists across India.
            </p>
        </div>
    </div>

    <!-- 3 Pillars -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 text-center space-y-3 shadow-xs">
            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mx-auto text-emerald-600">
                🐠
            </div>
            <h3 class="text-base font-bold text-slate-900 font-heading">100% Quarantined & Healthy</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Every fish undergoes a minimum 14-day quarantine and conditioning before dispatch to ensure zero parasites, peak vitality, and disease-free health.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 text-center space-y-3 shadow-xs">
            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mx-auto text-emerald-600">
                📦
            </div>
            <h3 class="text-base font-bold text-slate-900 font-heading">Pure Oxygen Packaging</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Double-bagged in heavy-duty polyethylene with medical pure oxygen and temperature-controlled insulated styrofoam boxes for stress-free travel.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 text-center space-y-3 shadow-xs">
            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mx-auto text-emerald-600">
                ✈️
            </div>
            <h3 class="text-base font-bold text-slate-900 font-heading">Live Arrival Guarantee</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Guaranteed live, active, and healthy delivery right to your doorstep with our hassle-free DOA replacement or instant refund coverage.
            </p>
        </div>
    </div>

    <!-- Story Content -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xs space-y-4 text-xs text-slate-600 leading-relaxed">
        <h2 class="text-lg font-bold text-slate-900 font-heading">Our Aquaculture Promise</h2>
        <p>
            Unlike open online marketplaces where third-party sellers send unconditioned fish, N.K.D Aquatic Fish operates dedicated quarantine and aquaculture facilities in Alipurduar. We oversee water parameter monitoring (pH, GH, KH, TDS, temperature), veterinary screening, and premium nutrition for every Betta, Goldfish, Discus, Cichlid, Channa, and Exotic species.
        </p>
        <p>
            Every order is carefully inspected, packed in insulated thermocol containers with seasonal heat or cold packs, infused with pure medical oxygen, and dispatched through priority express couriers to minimize transit stress and ensure your fish arrives ready to thrive.
        </p>
    </div>

</div>
@endsection
