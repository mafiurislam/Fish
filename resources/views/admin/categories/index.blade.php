@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('admin_title', 'Categories')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Store Categories (Homepage Circles)</h3>
            <p class="text-xs text-slate-500 mt-0.5">Create, upload circular images, edit, reorder, or hide categories shown below the homepage banner.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Add New Category
        </a>
    </div>

    <!-- Mobile Card View -->
    <div class="space-y-3 md:hidden">
        @forelse($categories as $cat)
            <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 shadow-xs space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-emerald-500/80 shadow-xs flex-shrink-0 p-0.5">
                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-full h-full object-cover rounded-full" onerror="this.onerror=null; this.src='/images/nkd-logo.jpg';">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-extrabold text-sm text-slate-900 truncate">{{ $cat->name }}</h4>
                            <span class="text-[10px] font-mono font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">Order #{{ $cat->sort_order }}</span>
                        </div>
                        <div class="text-[11px] text-emerald-700 font-bold mt-0.5">{{ $cat->products_count }} products</div>
                        @if($cat->description)
                            <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $cat->description }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                    <form action="{{ route('admin.categories.toggle-active', $cat) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase cursor-pointer transition {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                            {{ $cat->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </form>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('home', ['category' => $cat->slug]) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-bold text-[11px]">View ↗</a>
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px]">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 font-bold text-[11px] cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/80 rounded-2xl p-8 text-center text-xs text-slate-400">
                No categories found. Click "Add New Category" to create one.
            </div>
        @endforelse
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Circle Image</th>
                        <th class="py-3.5 px-4">Category Name</th>
                        <th class="py-3.5 px-4">Store Link</th>
                        <th class="py-3.5 px-4">Products</th>
                        <th class="py-3.5 px-4">Sort Order</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-emerald-500/80 shadow-xs flex-shrink-0 p-0.5">
                                    <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-full h-full object-cover rounded-full" onerror="this.onerror=null; this.src='/images/nkd-logo.jpg';">
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $cat->name }}
                                @if($cat->description)
                                    <span class="block text-[11px] text-slate-400 font-normal truncate max-w-xs mt-0.5">{{ $cat->description }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px]">
                                <a href="{{ route('home', ['category' => $cat->slug]) }}" target="_blank" class="text-emerald-700 hover:underline">
                                    /?category={{ $cat->slug }} ↗
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-emerald-700">
                                {{ $cat->products_count }} items
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600 font-bold">
                                {{ $cat->sort_order }}
                            </td>
                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.categories.toggle-active', $cat) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="Click to toggle Active/Inactive" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase cursor-pointer transition {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="text-slate-700 hover:text-emerald-700 font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category? Products inside may become uncategorized.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold ml-2 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
