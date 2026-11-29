@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('admin_title', 'Categories')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Product Categories</h3>
            <p class="text-xs text-slate-500 mt-0.5">Organize your store catalog with custom icons, banner images, and subcategories.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Add New Category
        </a>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Image / Icon</th>
                        <th class="py-3.5 px-4">Category Name</th>
                        <th class="py-3.5 px-4">Slug</th>
                        <th class="py-3.5 px-4">Subcategories</th>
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
                                <div class="w-11 h-11 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-emerald-500/80 shadow-xs text-xl flex-shrink-0 p-0.5">
                                    @if($cat->image_url)
                                        <img src="{{ $cat->image_url }}" class="w-full h-full object-cover rounded-full" onerror="this.onerror=null; this.src='/images/nkd-logo.jpg';">
                                    @else
                                        <span>{{ $cat->icon ?? '🐠' }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $cat->name }}
                                @if($cat->description)
                                    <span class="block text-[11px] text-slate-400 font-normal truncate max-w-xs mt-0.5">{{ $cat->description }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500">
                                /category/{{ $cat->slug }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($cat->subcategories->count() > 0)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($cat->subcategories as $sub)
                                            <span class="bg-slate-100 text-slate-700 text-[10px] px-2 py-0.5 rounded-md border border-slate-200 font-medium">
                                                {{ $sub->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">None</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-bold text-emerald-700">
                                {{ $cat->products_count }} items
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-500">
                                {{ $cat->sort_order }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-slate-700 hover:text-emerald-700 font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category? Products inside may become uncategorized.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold ml-2 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
