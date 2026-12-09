@props(['business', 'showPromotedBadge' => true])

@php
    $isPromoted = $showPromotedBadge && $business->hasActivePromotion();
@endphp

<article class="heritage-card overflow-hidden flex flex-col h-full">
    <a href="{{ route('businesses.show', $business->slug) }}" class="relative block aspect-[16/10] bg-cream-soft overflow-hidden group">
        <img
            src="{{ $business->coverImageUrl() }}"
            alt="{{ $business->name }}"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-1 rounded-md bg-ink/85 text-cream text-[11px] font-semibold tracking-wide">
                {{ $business->businessTypeLabel() }}
            </span>
            @if($business->is_hidden_gem)
                <span class="px-2.5 py-1 rounded-md bg-olive text-white text-[11px] font-semibold">
                    Hidden Gem
                </span>
            @endif
        </div>

        @if($isPromoted)
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-gold text-white text-[11px] font-semibold tracking-wide">
                Sponsored
            </span>
        @elseif($business->is_featured)
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-white/95 text-olive border border-border text-[11px] font-semibold">
                Unggulan
            </span>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div class="space-y-2">
            <div class="flex items-center justify-between gap-2 text-xs text-muted">
                <span class="truncate">{{ $business->category?->name ?? 'Potensi Lokal' }}</span>
                @if($business->reviews_count > 0)
                    <span class="inline-flex items-center gap-1 font-semibold text-ink shrink-0">
                        <i data-lucide="star" class="w-3.5 h-3.5 text-gold fill-gold"></i>
                        {{ number_format($business->rating_avg, 1) }}
                        <span class="text-muted font-normal">({{ $business->reviews_count }})</span>
                    </span>
                @else
                    <span class="text-xs text-muted shrink-0">Belum ada ulasan</span>
                @endif
            </div>

            <h3 class="font-display text-lg font-semibold text-ink leading-snug line-clamp-2">
                <a href="{{ route('businesses.show', $business->slug) }}" class="hover:text-olive transition-colors">
                    {{ $business->name }}
                </a>
            </h3>

            <p class="text-sm text-muted line-clamp-2 leading-relaxed">
                {{ $business->short_description ?: \Illuminate\Support\Str::limit($business->description, 110) }}
            </p>
        </div>

        <div class="pt-3 border-t border-border flex items-center justify-between gap-3 text-xs">
            <span class="inline-flex items-center gap-1.5 text-muted truncate">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-olive shrink-0"></i>
                <span class="truncate">{{ $business->region?->name }}, {{ $business->region?->province }}</span>
            </span>
            <a href="{{ route('businesses.show', $business->slug) }}" class="font-semibold text-olive hover:text-gold transition-colors shrink-0">
                Detail
            </a>
        </div>
    </div>
</article>
