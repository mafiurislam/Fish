@extends('layouts.app')

@section('title', 'Privacy Policy — NKD Aquatic Fish (N.K.D Aquatic Fish)')
@section('meta_description', 'Privacy Policy of NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar. Learn how we protect your personal information, order details, and secure online payments.')
@section('canonical_url', route('page.privacy'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <div class="border-b border-slate-200 pb-4">
        <h1 class="text-3xl font-extrabold text-slate-900 font-heading">Privacy Policy</h1>
        <p class="text-xs text-slate-400 mt-1">Last Updated: October 2026</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xs space-y-4 text-xs text-slate-600 leading-relaxed">
        <p>
            At N.K.D Aquatic Fish, we prioritize the privacy and security of our customer's personal data. This Privacy Policy documents how we collect, store, and utilize information during your visits and purchases.
        </p>

        <h3 class="text-sm font-bold text-slate-900 pt-2">1. Information We Collect</h3>
        <p>
            When you register, place an order, or browse our website, we collect your name, email address, mobile phone number, and delivery street address to fulfill orders and communicate delivery updates.
        </p>

        <h3 class="text-sm font-bold text-slate-900 pt-2">2. Payment Security</h3>
        <p>
            N.K.D Aquatic Fish does <strong>not</strong> store sensitive credit card credentials, debit card CVVs, or bank net banking passwords. All online transactions are processed through RBI-authorized payment aggregators (such as Razorpay) using 256-bit encryption.
        </p>

        <h3 class="text-sm font-bold text-slate-900 pt-2">3. How We Use Your Data</h3>
        <p>
            We use your data solely for order fulfillment, PIN-code delivery dispatch, sending SMS/email receipts, fraud detection, and customer support. We never sell customer records to third-party telemarketers.
        </p>

        <h3 class="text-sm font-bold text-slate-900 pt-2">4. Cookies & Session Storage</h3>
        <p>
            We use functional session cookies to remember items in your shopping basket, save your preferred PIN code, and maintain your login session.
        </p>
    </div>

</div>
@endsection
