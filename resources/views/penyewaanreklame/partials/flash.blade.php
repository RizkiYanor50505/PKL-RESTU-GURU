@if (session('success'))
    <div class="sage-subcard mb-5 flex items-center gap-2.5 border-teal/30 bg-sage-soft px-4 py-3 text-sm font-semibold text-ink">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal text-white">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="sage-subcard mb-5 flex items-center gap-2.5 border-orange/40 bg-[#FFF4ED] px-4 py-3 text-sm font-semibold text-orange-text">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange text-white">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01"/>
            </svg>
        </span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="sage-subcard mb-5 border-orange/40 bg-[#FFF4ED] p-4 text-sm text-orange-text">
        <div class="flex items-center gap-2 font-semibold">
            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange text-white text-xs font-bold">!</span>
            <span>Terdapat kesalahan pada input:</span>
        </div>
        <ul class="mt-1.5 list-disc pl-6 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
