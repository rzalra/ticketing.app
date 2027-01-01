@props(['title', 'date', 'location', 'price', 'image', 'href' => null])

@php
    $formattedPrice = $price ? 'Rp ' . number_format($price, 0, ',', '.') : 'Harga tidak tersedia';
    $formattedDate = $date ? \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d F Y, H:i') : 'Tanggal tidak tersedia';
    $imageUrl = $image
        ? (filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('images/events/' . $image))
        : 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp';
@endphp

<a href="{{ $href ?? '#' }}" class="block">
    <div class="card bg-base-100 h-96 shadow-sm hover:shadow-md transition-shadow duration-300">
        <figure class="h-48 overflow-hidden bg-gray-100">
            <img src="{{ $imageUrl }}" alt="{{ $title }}" class="w-full h-full object-cover" onerror="this.src='https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp'" />
        </figure>
        <div class="card-body">
            <h2 class="card-title line-clamp-1">
                {{ $title }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $formattedDate }}
            </p>

            <p class="text-sm text-gray-700 line-clamp-1">
                📍 {{ $location }}
            </p>

            <p class="font-bold text-lg mt-2 text-blue-900">
                {{ $formattedPrice }}
            </p>
        </div>
    </div>
</a>
