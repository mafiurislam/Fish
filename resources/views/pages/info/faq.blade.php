@extends('layouts.app')

@php
    $faqSchemaItems = [
        [
            'q' => 'How are live fish safely packed and shipped?',
            'a' => 'Fish are securely packaged in thick, rounded-corner polyethylene bags filled with conditioned water and medical pure oxygen. Bags are insulated inside heavy-duty styrofoam coolers with seasonal heat packs or cool packs to maintain optimal water temperature throughout transit.',
        ],
        [
            'q' => 'What is your 100% Live Arrival Guarantee (DOA)?',
            'a' => 'We guarantee 100% live arrival on all fish shipments. In the rare event a fish arrives dead, simply share a clear photograph or 30-second video of the specimen inside the unopened bag within 2 hours of delivery to our WhatsApp helpline (8101606592). We will immediately reship a replacement or process a full refund.',
        ],
        [
            'q' => 'What is the shipping cost and free delivery threshold?',
            'a' => 'Orders of ₹999 and above qualify for FREE Insulated Express Shipping. For orders below ₹999, a flat shipping fee of ₹99 applies, which covers custom styrofoam boxes, oxygenation, and thermal conditioning packs.',
        ],
        [
            'q' => 'How should I acclimatize my fish when they arrive?',
            'a' => 'Float the sealed shipping bag in your aquarium for 15 to 20 minutes to equalize water temperature. Open the bag, slowly introduce a cup of aquarium water every 5 minutes for 15 minutes, then gently net the fish into your aquarium. Avoid pouring shipping water directly into your tank.',
        ],
        [
            'q' => 'Are all fish quarantined before shipping?',
            'a' => 'Yes. Every fish undergoes a mandatory 14-day quarantine period in our specialized biosecurity facility where they are observed, health-screened, and transitioned to high-protein feeds before becoming eligible for dispatch.',
        ],
        [
            'q' => 'What payment methods do you accept?',
            'a' => 'We accept all major payment modes including UPI (Google Pay, PhonePe, Paytm), Visa/MasterCard/RuPay credit & debit cards, NetBanking, and Cash on Delivery.',
        ],
    ];
@endphp

@section('title', 'Aquarium Fish FAQ — Shipping, Live Arrival & Care | NKD Aquatic Fish (N.K.D Aquatic Fish)')
@section('meta_description', 'Answers to frequently asked questions about buying live aquatic fish & aquarium fish online from NKD Aquatic Fish (N.K.D Aquatic Fish), pure oxygen packing, DOA guarantee & fish care.')
@section('meta_keywords', 'NKD Aquatic Fish FAQ, Live Fish Shipping India, Aquarium Fish Acclimatization, DOA Live Arrival Guarantee, Buy Aqua Fish Online')
@section('canonical_url', route('page.faq'))

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::faqSchema($faqSchemaItems)) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema([
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'FAQ', 'url' => route('page.faq')],
    ])) !!}</script>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="text-center space-y-2">
        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">
            Help Center
        </span>
        <h1 class="text-3xl font-extrabold text-slate-900 font-heading">Frequently Asked Questions</h1>
        <p class="text-xs text-slate-500">Quick answers on live fish shipping, acclimatization, DOA guarantee, and care.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs divide-y divide-slate-100 text-xs">
        
        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">How are live fish safely packed and shipped?</h3>
            <p class="text-slate-600 leading-relaxed">
                Fish are securely packaged in thick, rounded-corner polyethylene bags filled with conditioned water and medical pure oxygen. Bags are insulated inside heavy-duty styrofoam coolers with seasonal heat packs or cool packs to maintain optimal water temperature throughout transit.
            </p>
        </div>

        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">What is your 100% Live Arrival Guarantee (DOA)?</h3>
            <p class="text-slate-600 leading-relaxed">
                We guarantee 100% live arrival on all fish shipments. In the rare event a fish arrives dead, simply share a clear photograph or 30-second video of the specimen inside the unopened bag within 2 hours of delivery to our WhatsApp helpline (<a href="https://wa.me/918101606592" target="_blank" class="text-emerald-600 font-bold hover:underline">8101606592</a>). We will immediately reship a replacement or process a full refund.
            </p>
        </div>

        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">What is the shipping cost and free delivery threshold?</h3>
            <p class="text-slate-600 leading-relaxed">
                Orders of ₹999 and above qualify for <strong>FREE Insulated Express Shipping</strong>. For orders below ₹999, a flat shipping fee of ₹99 applies, which covers custom styrofoam boxes, oxygenation, and thermal conditioning packs.
            </p>
        </div>

        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">How should I acclimatize my fish when they arrive?</h3>
            <p class="text-slate-600 leading-relaxed">
                Float the sealed shipping bag in your aquarium for 15 to 20 minutes to equalize water temperature. Open the bag, slowly introduce a cup of aquarium water every 5 minutes for 15 minutes, then gently net the fish into your aquarium. Avoid pouring shipping water directly into your tank.
            </p>
        </div>

        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">Are all fish quarantined before shipping?</h3>
            <p class="text-slate-600 leading-relaxed">
                Yes. Every fish undergoes a mandatory 14-day quarantine period in our specialized biosecurity facility where they are observed, health-screened, and transitioned to high-protein feeds before becoming eligible for dispatch.
            </p>
        </div>

        <div class="py-4 space-y-1.5">
            <h3 class="text-sm font-bold text-slate-900">What payment methods do you accept?</h3>
            <p class="text-slate-600 leading-relaxed">
                We accept all major payment modes including UPI (Google Pay, PhonePe, Paytm), Visa/MasterCard/RuPay credit & debit cards, NetBanking, and Cash on Delivery.
            </p>
        </div>

    </div>

</div>
@endsection
