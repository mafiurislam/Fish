@extends('layouts.app')

@section('title', 'Live Fish Shipping, Oxygen Packing & 100% Live Arrival Guarantee — NKD Aquatic Fish')
@section('meta_description', 'Learn how NKD Aquatic Fish (N.K.D Aquatic Fish) ships live aquatic fish & aquarium fish safely across India from Alipurduar with pure medical oxygen packing and 100% DOA Live Arrival Guarantee.')
@section('meta_keywords', 'Live Fish Shipping India, Aquarium Fish Delivery West Bengal, Pure Oxygen Fish Packing, 100% Live Arrival Guarantee, NKD Aquatic Fish Shipping')
@section('canonical_url', route('page.shipping'))

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema([
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Live Fish Shipping & Live Arrival Policy', 'url' => route('page.shipping')],
    ])) !!}</script>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <div class="border-b border-slate-200 pb-4">
        <h1 class="text-3xl font-extrabold text-slate-900 font-heading">Live Fish Shipping & Live Arrival Policy</h1>
        <p class="text-xs text-slate-400 mt-1">Guidelines for specialized aquatic packaging, courier transit, and our 100% Live Arrival Guarantee.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xs space-y-6 text-xs text-slate-600 leading-relaxed">
        
        <div>
            <h3 class="text-sm font-bold text-slate-900 mb-2">1. Delivery Zones & Safe Transit</h3>
            <p>
                We service aquarium hobbyists across India using specialized priority air and express logistics. All shipments are packed in Alipurduar with medical oxygen and routed through express logistics to ensure maximum safety.
            </p>
        </div>

        <div>
            <h3 class="text-sm font-bold text-slate-900 mb-2">2. Packaging Standards & Shipping Rates</h3>
            <ul class="list-disc list-inside space-y-1 text-slate-700">
                <li>Orders ₹999 and above: <strong>FREE Insulated Express Shipping</strong></li>
                <li>Orders under ₹999: Flat ₹99 insulated oxygen box packaging & shipping</li>
                <li>Heavy duty styrofoam thermocol box with pure medical oxygen included free on all orders</li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold text-slate-900 mb-2">3. Weekly Dispatch Schedule</h3>
            <p>To avoid live animals staying in courier warehouses over weekends, we dispatch live fish on a strict schedule:</p>
            <ul class="list-disc list-inside space-y-1 text-slate-700 mt-1">
                <li>Monday through Thursday: Regular priority dispatches for all interstate destinations</li>
                <li>Friday and Saturday: Local same-day & regional priority deliveries</li>
                <li>Sunday: Dedicated tank water maintenance and fasting day for fish scheduled to ship</li>
            </ul>
        </div>

        <div id="refunds" class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 mb-2">4. 100% Live Arrival Guarantee (DOA Policy)</h3>
            <p>
                We stand behind the health and vitality of every fish we ship. In the rare event a fish does not survive transit:
            </p>
            <ul class="list-disc list-inside space-y-1 text-slate-700 mt-1">
                <li>Take a clear photo or video of the fish inside the <strong>unopened original shipping bag</strong> within 2 hours of delivery.</li>
                <li>Send the image along with your order number via WhatsApp or call us at <strong><a href="https://wa.me/918101606592" target="_blank" class="text-emerald-600 hover:underline">8101606592</a></strong>.</li>
                <li>We will immediately dispatch a free replacement or credit a 100% full refund to your original payment method.</li>
            </ul>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 mb-2">5. Acclimatization Instructions</h3>
            <p>
                Float the unopened shipping bag in your aquarium for 15-20 minutes to equalize water temperature. Slowly introduce small amounts of tank water every 5 minutes before netting the fish into your aquarium. Do not add shipping water into your main tank.
            </p>
        </div>

    </div>

</div>
@endsection
