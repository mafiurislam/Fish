@extends('layouts.admin')

@section('title', 'Bulk Product Import')
@section('admin_title', 'Bulk Product Import (CSV)')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1 transition">
            ← Back to Products List
        </a>
        <a href="{{ route('admin.products.import.template') }}" class="bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 border border-emerald-500/30 text-xs font-bold px-3 py-1.5 rounded-xl transition flex items-center gap-1.5">
            📥 Download Sample CSV Template
        </a>
    </div>

    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="bg-rose-950/40 border border-rose-800 rounded-2xl p-5 text-rose-300 text-xs space-y-2">
            <h4 class="font-bold text-rose-200 text-sm flex items-center gap-2">
                <span>⚠️</span> Some rows could not be imported:
            </h4>
            <ul class="list-disc pl-5 space-y-1 text-slate-300">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xs space-y-6">
        <div>
            <h3 class="text-base font-bold text-white mb-1">Upload CSV File</h3>
            <p class="text-xs text-slate-400">
                Quickly add hundreds of grocery items and fresh produce in seconds. Make sure your file follows the column format below.
            </p>
        </div>

        <form action="{{ route('admin.products.import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="border-2 border-dashed border-slate-700 hover:border-emerald-500 rounded-2xl p-8 text-center bg-slate-950/40 transition">
                <div class="w-12 h-12 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                    📄
                </div>
                <label for="csv_file" class="cursor-pointer block">
                    <span class="text-sm font-semibold text-emerald-400 hover:underline">Choose CSV File</span>
                    <span class="text-xs text-slate-500 block mt-1">or drag and drop here (Max 5MB)</span>
                    <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" required class="mt-4 text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                </label>
                @error('csv_file')
                    <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-6 py-2.5 rounded-xl shadow-md transition flex items-center gap-2">
                    <span>🚀</span> Upload & Process CSV
                </button>
            </div>
        </form>
    </div>

    <!-- Instructions & Column Guidelines -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xs space-y-4">
        <h4 class="text-sm font-bold text-white flex items-center gap-2">
            <span>📋</span> CSV Format & Column Guidelines
        </h4>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950/80 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-3">Column</th>
                        <th class="p-3">Required</th>
                        <th class="p-3">Example</th>
                        <th class="p-3">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono text-[11px]">
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">name</td>
                        <td class="p-3 text-rose-400">Yes</td>
                        <td class="p-3 text-slate-200">Fresh Tomatoes</td>
                        <td class="p-3 font-sans text-slate-400">Full product title displayed to customers</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">sku</td>
                        <td class="p-3 text-rose-400">Yes</td>
                        <td class="p-3 text-slate-200">VEG-TOM-001</td>
                        <td class="p-3 font-sans text-slate-400">Unique alphanumeric code</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">category_slug</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">fresh-vegetables</td>
                        <td class="p-3 font-sans text-slate-400">Matches category slug; defaults to first category if missing</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">product_type</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">loose</td>
                        <td class="p-3 font-sans text-slate-400">loose, packaged, or countable</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">base_unit</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">kg</td>
                        <td class="p-3 font-sans text-slate-400">kg, gram, packet, piece, litre</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">base_price</td>
                        <td class="p-3 text-rose-400">Yes</td>
                        <td class="p-3 text-slate-200">40.00</td>
                        <td class="p-3 font-sans text-slate-400">Unit base selling price in ₹</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">compare_price</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">50.00</td>
                        <td class="p-3 font-sans text-slate-400">Original MRP for showing discount strike-through</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">stock_quantity</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">100</td>
                        <td class="p-3 font-sans text-slate-400">Numeric units in stock</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">is_loose_weight</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">1</td>
                        <td class="p-3 font-sans text-slate-400">1 for loose produce pricing, 0 for fixed items</td>
                    </tr>
                    <tr>
                        <td class="p-3 text-emerald-400 font-bold">weight_increment_kg</td>
                        <td class="p-3 text-slate-400">Optional</td>
                        <td class="p-3 text-slate-200">0.250</td>
                        <td class="p-3 font-sans text-slate-400">e.g. 0.250 (250g), 0.500 (500g)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
