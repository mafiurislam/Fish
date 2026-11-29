@extends('layouts.app')

@section('title', "Track Order #{$order->order_number} - N.K.D Aquatic Fish")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-xs text-slate-400 gap-2 mb-1">
                <a href="{{ route('account.orders') }}" class="hover:text-emerald-600">&larr; Back to Orders</a>
            </nav>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Live Order Tracking</h1>
            <p class="text-xs text-slate-500 font-mono">Order #{{ $order->order_number }}</p>
        </div>
        <span class="px-3.5 py-1 rounded-full border text-xs font-bold uppercase {{ $order->status_badge_class }}">
            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
        </span>
    </div>

    @php
        $steps = [
            'confirmed' => ['label' => 'Order Confirmed', 'icon' => '📝'],
            'processing' => ['label' => 'Picked from Farm & Inventory', 'icon' => '🥦'],
            'packed' => ['label' => 'Packed Fresh', 'icon' => '📦'],
            'out_for_delivery' => ['label' => 'Out for Delivery', 'icon' => '🛵'],
            'delivered' => ['label' => 'Delivered to Doorstep', 'icon' => '🏠'],
        ];

        $statusOrder = ['pending', 'confirmed', 'processing', 'packed', 'ready_for_dispatch', 'out_for_delivery', 'delivered'];
        $currentIdx = array_search($order->order_status, $statusOrder);
        if ($currentIdx === false) $currentIdx = 0;
        $isCancelled = in_array($order->order_status, ['cancelled', 'refund_pending', 'refunded']);
    @endphp

    <!-- Step Progress Tracker Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-xs space-y-8">
        
        @if(!$isCancelled)
            <div class="relative">
                <!-- Progress Line -->
                <div class="hidden sm:block absolute top-6 left-6 right-6 h-1 bg-slate-200 z-0">
                    <div class="h-1 bg-emerald-600 transition-all duration-500" style="width: {{ min(100, max(10, ($currentIdx / 6) * 100)) }}%"></div>
                </div>

                <!-- Steps Nodes -->
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-6 sm:gap-2 relative z-10">
                    @foreach($steps as $key => $s)
                        @php
                            $stepIdx = array_search($key, $statusOrder);
                            $isPassed = $currentIdx >= $stepIdx;
                            $isCurrent = $order->order_status === $key;
                        @endphp
                        <div class="flex sm:flex-col items-center gap-3 sm:text-center">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg font-bold transition shadow-sm {{ $isPassed ? 'bg-emerald-600 text-white ring-4 ring-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                {{ $s['icon'] }}
                            </div>
                            <div>
                                <div class="text-xs font-bold {{ $isPassed ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $s['label'] }}
                                </div>
                                @if($isCurrent)
                                    <span class="inline-block text-[10px] text-emerald-700 bg-emerald-100 font-bold px-2 py-0.5 rounded-full mt-0.5 animate-pulse">
                                        Active Step
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-rose-50 border border-rose-200 p-6 rounded-2xl text-center space-y-2">
                <span class="text-3xl block">❌</span>
                <h3 class="text-base font-bold text-rose-800">Order {{ ucfirst($order->order_status) }}</h3>
                <p class="text-xs text-rose-600 max-w-md mx-auto">
                    {{ $order->cancellation_reason ?? 'This order was cancelled. Any payment made will be refunded according to store policy.' }}
                </p>
            </div>
        @endif

        <!-- Estimated Delivery Banner -->
        <div class="bg-emerald-50/70 border border-emerald-200/80 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🛵</span>
                <div>
                    <div class="font-bold text-slate-900">Delivery Window: {{ $order->delivery_slot }}</div>
                    <div class="text-slate-500">Destination: {{ $order->recipient_name }}, {{ $order->full_address }}</div>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] text-slate-400 font-semibold block uppercase">Delivery & WhatsApp Helpline</span>
                <a href="https://wa.me/918101606592" target="_blank" class="font-bold text-emerald-800 hover:text-emerald-600 transition">8101606592</a>
            </div>
        </div>

        <!-- Activity History Log -->
        <div class="pt-4 border-t border-slate-100 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 font-heading">Status History Updates</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($order->statusHistories as $log)
                    <div class="py-3 flex items-start justify-between gap-4">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 flex-shrink-0"></span>
                            <div>
                                <div class="font-bold text-slate-800 uppercase tracking-wide text-[11px]">{{ ucfirst(str_replace('_', ' ', $log->status)) }}</div>
                                <div class="text-slate-600 mt-0.5">{{ $log->comment }}</div>
                            </div>
                        </div>
                        <div class="text-[11px] text-slate-400 font-mono whitespace-nowrap">
                            {{ $log->created_at->format('d M, h:i A') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
