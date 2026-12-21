@php
    $materialImage = $listing->media->first()?->url;
    $materialImage = $materialImage
        ? (str_starts_with($materialImage, 'http') ? $materialImage : \Illuminate\Support\Facades\Storage::disk('public')->url($materialImage))
        : null;
    $materialUnit = $listing->material?->measurementUnit?->unit_name ?? __('units');
@endphp

<article class="gh-material-card">
    <div class="gh-material-image-wrap">
        @if ($materialImage)
            <img src="{{ $materialImage }}" alt="{{ $listing->material?->material_name }}" loading="lazy">
        @else
            <div class="h-full w-full" aria-hidden="true"></div>
        @endif
    </div>
    <div class="gh-material-info">
        <h3>{{ $listing->material?->material_name ?? __('Material') }}</h3>
        <p>{{ $listing->description ?: ($listing->material?->description ?: __('Available from :supplier', ['supplier' => $listing->supplierProfile?->supplier_name ?? __('supplier')])) }}</p>
        <div class="gh-material-details">
            @if ($listing->material?->category?->category_name)
                <div class="gh-material-detail">
                    <span>{{ __('Best for') }}</span>
                    <span>{{ $listing->material->category->category_name }}</span>
                </div>
            @endif
            <div class="gh-material-detail">
                <span>{{ __('Price') }}</span>
                <span>{{ $listing->unit_price !== null ? 'MMK ' . number_format((float) $listing->unit_price, 2) . ' / ' . ($listing->material?->measurementUnit?->unit_name ?? __('unit')) : __('Contact supplier') }}</span>
            </div>
            @if ($listing->minimum_order_quantity !== null)
                <div class="gh-material-detail">
                    <span>{{ __('Available stock') }}</span>
                    <span>{{ rtrim(rtrim(number_format((float) $listing->minimum_order_quantity, 3), '0'), '.') }} {{ $materialUnit }}</span>
                </div>
            @endif
        </div>
    </div>
    <a href="{{ $actionUrl }}" class="gh-material-rfq">
        <span aria-hidden="true">+</span>
        {{ __('Add to RFQ cart') }}
    </a>
</article>
