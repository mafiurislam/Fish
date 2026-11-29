@if(session('success') || session('error') || session('status') || $errors->any())
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-2xl flex items-center justify-between text-sm shadow-xs" x-data="{ show: true }" x-show="show">
            <div class="flex items-center gap-2">
                <span class="text-emerald-600 text-lg">✅</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-emerald-700 hover:text-emerald-900">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-2xl flex items-center justify-between text-sm shadow-xs" x-data="{ show: true }" x-show="show">
            <div class="flex items-center gap-2">
                <span class="text-rose-600 text-lg">⚠️</span>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button @click="show = false" class="text-rose-700 hover:text-rose-900">&times;</button>
        </div>
    @endif

    @if(session('status'))
        <div class="bg-blue-50 border border-blue-200 text-blue-900 px-4 py-3 rounded-2xl flex items-center justify-between text-sm shadow-xs" x-data="{ show: true }" x-show="show">
            <div class="flex items-center gap-2">
                <span class="text-blue-600 text-lg">ℹ️</span>
                <span class="font-medium">{{ session('status') }}</span>
            </div>
            <button @click="show = false" class="text-blue-700 hover:text-blue-900">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-2xl text-sm shadow-xs" x-data="{ show: true }" x-show="show">
            <div class="flex items-center justify-between mb-1">
                <div class="flex items-center gap-2 font-bold text-rose-800">
                    <span>⚠️</span> Please fix the following errors:
                </div>
                <button @click="show = false" class="text-rose-700 hover:text-rose-900">&times;</button>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 ml-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endif
