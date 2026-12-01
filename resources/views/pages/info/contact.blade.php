@extends('layouts.app')

@php
    $seoStore = \App\Support\SeoHelper::storeProfile();
@endphp

@section('title', 'Contact NKD Aquatic Fish (N.K.D Aquatic Fish) — Helpline, WhatsApp & Alipurduar Location')
@section('meta_description', 'Contact NKD Aquatic Fish (N.K.D Aquatic Fish) in Alipurduar, West Bengal (Pin 736207). Call or WhatsApp 8101606592 for live aquarium fish orders, shipping support, and fish care advice.')
@section('meta_keywords', 'Contact NKD Aquatic Fish, N.K.D Aquatic Fish Phone Number, NKD Aquatic Fish Alipurduar Address, Aquarium Fish Support India')
@section('canonical_url', route('page.contact'))

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => 'Contact NKD Aquatic Fish (N.K.D Aquatic Fish)',
        'url' => route('page.contact'),
        'mainEntity' => ['@id' => rtrim(url('/'), '/') . '/#localbusiness'],
    ]) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema([
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Contact Us', 'url' => route('page.contact')],
    ])) !!}</script>
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="text-center space-y-3">
        <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" class="w-20 h-20 rounded-full object-cover mx-auto border-4 border-emerald-500 shadow-lg">
        <div>
            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                We Are Here to Help
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 font-heading mt-2">Contact N.K.D Aquatic Fish</h1>
            <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">Have questions about an order, live fish transit, or tank acclimatization? Reach out to Nilkumar Das & our aqua care team.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        
        <!-- Contact Info Cards -->
        <div class="md:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5 text-xs">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0">
                        📞
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Customer Helpline</h4>
                        <p class="text-slate-800 font-bold mt-0.5"><a href="tel:8101606592" class="hover:text-emerald-600 transition">8101606592</a></p>
                        <p class="text-[11px] text-emerald-700 font-medium">Daily: 6:00 AM - 10:00 PM</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-[#25D366]/15 text-[#25D366] flex items-center justify-center text-lg flex-shrink-0">
                        💬
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">WhatsApp Care</h4>
                        <p class="text-emerald-600 font-bold mt-0.5"><a href="https://wa.me/918101606592?text=Hello%20NKD%20Aquatic%20Fish" target="_blank" class="hover:underline transition">8101606592</a></p>
                        <p class="text-[11px] text-emerald-700 font-medium">Click to chat instantly on WhatsApp</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0">
                        ✉️
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Email Support</h4>
                        <p class="text-slate-800 font-bold mt-0.5"><a href="mailto:nilkumardas90@gmail.com" class="hover:text-emerald-600 transition">nilkumardas90@gmail.com</a></p>
                        <p class="text-[11px] text-slate-400">Response within 2 hours</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0">
                        📍
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Location &amp; Google Business Profile</h4>
                        <p class="text-slate-700 font-medium mt-0.5 leading-relaxed">Nilkumar Das • N.K.D Aquatic Fish<br>{{ $seoStore['address'] }}</p>
                        <a href="{{ $seoStore['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-emerald-700 hover:text-emerald-800 font-bold mt-1.5 hover:underline">
                            <span>View N.K.D Aquatic Fish on Google Maps &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Message Form -->
        <div class="md:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 font-heading mb-4">Send Us a Message</h3>

            <form action="{{ route('page.contact.submit') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="name" required placeholder="Name" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="Email" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone" placeholder="Phone" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Subject *</label>
                        <input type="text" name="subject" required placeholder="e.g. Order Delivery Query" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Message *</label>
                    <textarea name="message" rows="4" required placeholder="How can our care team assist you today?" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden"></textarea>
                </div>

                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-3 px-6 rounded-xl shadow-md shadow-emerald-600/20 transition">
                    Send Message &rarr;
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
