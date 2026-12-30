<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watamu Outdoor Rattan Furniture | Handcrafted Coastal Elegance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        html {
            scroll-behavior: smooth;
            font-family: 'Inter', sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .comment-section {
            background: #fafaf9;
            border-radius: 12px;
            padding: 12px;
            margin-top: 12px;
            border: 1px solid #f5f5f4;
        }

        .admin-reply {
            margin-left: 12px;
            border-left: 3px solid #0d9488;
            padding-left: 12px;
            margin-top: 8px;
            background: #f0fdfa;
            border-radius: 0 8px 8px 0;
        }

        .product-card {
            transition: transform 0.28s ease, box-shadow 0.28s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }

        .testimonial-container,
        .suggestion-container {
            scrollbar-width: none;
            -ms-overflow-style: none;
            display: flex;
            overflow-x: auto;
            gap: 1.5rem;
            padding-bottom: 1.5rem;
            scroll-snap-type: x mandatory;
        }

        .testimonial-container::-webkit-scrollbar,
        .suggestion-container::-webkit-scrollbar {
            display: none;
        }

        .testimonial-card,
        .suggestion-card {
            min-width: 310px;
            max-width: 360px;
            flex-shrink: 0;
            scroll-snap-align: start;
        }

        #postModal.hidden,
        #reviewModal.hidden,
        #quickViewModal.hidden {
            display: none;
        }
    </style>
</head>

<body class="bg-stone-50 text-slate-800 antialiased">

    {{-- Top Announcement Strip --}}
    <div class="bg-slate-900 text-stone-200 text-[11px] py-2 px-4 text-center tracking-wide">
        <span class="text-teal-400 font-semibold">Watamu Workshop:</span> Custom outdoor &amp; hotel rattan sets • Fast Coast &amp; nationwide delivery across Kenya
    </div>

    {{-- Navigation --}}
    <nav class="bg-white/95 backdrop-blur border-b border-stone-200/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex justify-between items-center gap-4">
            <a href="/" class="flex items-center gap-3.5 min-w-0">
                <img src="{{ asset('logob/logo2.png') }}" alt="Watamu Rattan Furniture Logo" class="h-16 w-16 rounded-xl object-contain bg-[#f8f3e8] p-1 border border-stone-200 shrink-0">
                <div class="leading-tight">
                    <span class="block text-base sm:text-lg font-black text-teal-800 tracking-tight uppercase truncate">Watamu Rattan</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-amber-700">Furniture &amp; Restoration</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-7">
                <a href="/" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">Home</a>
                <a href="#collection" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">Collection</a>
                <a href="#updates" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">Workshop</a>
                <a href="#quote" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">Bulk Quotes</a>
                <a href="#about" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">Heritage</a>
                <a href="#faqs" class="text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-teal-700 transition">FAQs</a>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <a href="/login" class="px-4 py-2.5 bg-teal-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-teal-800 transition shadow-sm">
                    My Account
                </a>

                @php
                $cartCount = session('cart') ? collect(session('cart'))->sum('quantity') : 0;
                if ($cartCount === 0 && session('cart')) {
                $cartCount = count(session('cart'));
                }
                @endphp

                <a href="{{ route('cart.index') }}" aria-label="Shopping Cart"
                    class="relative inline-flex items-center justify-center p-2 text-slate-600 hover:text-teal-700 transition group">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span id="cart-badge"
                        class="absolute -top-1.5 -right-2 bg-emerald-500 text-white text-[11px] font-bold min-w-[19px] h-[19px] px-1 flex items-center justify-center rounded-full shadow-sm">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        </div>
    </nav>

    {{-- Toast Notification --}}
    @if(session('success'))
    <div id="msg" class="fixed top-24 right-5 z-50 bg-teal-800 text-white px-6 py-3.5 rounded-xl shadow-xl border border-teal-600 text-sm font-medium">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            const el = document.getElementById('msg');
            if (el) el.style.display = 'none';
        }, 4000);
    </script>
    @endif

    @if($errors->any())
    <div id="err-msg" class="fixed top-24 right-5 z-50 bg-red-700 text-white px-6 py-3.5 rounded-xl shadow-xl border border-red-500 text-sm font-medium">
        {{ $errors->first() }}
    </div>
    <script>
        setTimeout(() => {
            const el = document.getElementById('err-msg');
            if (el) el.style.display = 'none';
        }, 5000);
    </script>
    @endif

    @php
    $heroSlides = [
    [
    'badge' => 'Handcrafted in Watamu, Kenya',
    'title' => 'Coastal Elegance',
    'subtitle' => 'Durable, handcrafted outdoor rattan furniture, poolside sunbeds, and custom hospitality sets built for Kenyan homes, villas, and hotels.',
    'image' => asset('logob/sofaset.png'),
    'alt' => 'Watamu Outdoor Rattan Furniture Showroom',
    'cta_label' => 'Explore Collection',
    'cta_url' => '#collection',
    'cta_external' => false,
    ],
    [
    'badge' => 'Resort & Villa Comfort',
    'title' => 'Poolside Sunbed Deals',
    'subtitle' => 'Handwoven sunbeds and coastal lounge pieces designed for breezy verandas, beach houses, and boutique hotels.',
    'image' => asset('logob/sunbed.png'),
    'alt' => 'Oceanfront Poolside Sunbed',
    'cta_label' => 'Buy Now',
    'cta_url' => '#collection',
    'cta_external' => false,
    ],
    [
    'badge' => 'Dining & Patio Sets',
    'title' => 'Coastal Dining Sets',
    'subtitle' => 'Crafted in Watamu with custom sizing, hotel bulk quotes, and delivery across the Coast and nationwide.',
    'image' => asset('logob/saf.png'),
    'alt' => 'Coastal Dining & Lounge Set',
    'cta_label' => 'Request Quote',
    'cta_url' => '#quote',
    'cta_external' => false,
    ],
    ];
    @endphp

    {{-- Auto-Sliding Hero Section --}}
    <header id="hero-slider" class="relative bg-slate-900 text-white overflow-hidden select-none">
        <div class="relative min-h-[440px] sm:min-h-[520px] flex items-center">
            @foreach($heroSlides as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'opacity-100 z-10 relative' : 'opacity-0 z-0 absolute inset-0 pointer-events-none' }} w-full h-full transition-opacity duration-700 ease-in-out flex items-center">
                <img src="{{ $slide['image'] }}"
                    alt="{{ $slide['alt'] }}"
                    class="absolute inset-0 w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-slate-950/25 bg-gradient-to-t from-slate-950/80 via-slate-900/55 to-slate-900/45"></div>

                <div class="relative z-10 max-w-5xl mx-auto px-12 sm:px-16 py-20 sm:py-28 text-center w-full">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-amber-300 text-xs font-bold uppercase tracking-widest mb-5">
                        {{ $slide['badge'] }}
                    </span>
                    <h1 class="font-display text-4xl sm:text-6xl font-extrabold tracking-tight mb-5 drop-shadow">
                        {{ $slide['title'] }}
                    </h1>
                    <p class="text-base sm:text-xl text-stone-100 max-w-2xl mx-auto leading-relaxed mb-9 drop-shadow-sm">
                        {{ $slide['subtitle'] }}
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ $slide['cta_url'] }}"
                            @if($slide['cta_external']) target="_blank" rel="noopener" @endif
                            class="w-full sm:w-auto px-7 py-3.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs uppercase tracking-widest rounded-xl shadow-lg transition">
                            {{ $slide['cta_label'] }}
                        </a>
                        <a href="#quote" class="w-full sm:w-auto px-7 py-3.5 bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white border border-white/30 font-bold text-xs uppercase tracking-widest rounded-xl transition">
                            Request Custom / Hotel Quote
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

            <button type="button" onclick="prevHeroSlide()" aria-label="Previous slide"
                class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-900 shadow-lg z-20 absolute left-4 top-1/2 -translate-y-1/2 transition">
                <i class="fas fa-chevron-left text-sm"></i>
            </button>
            <button type="button" onclick="nextHeroSlide()" aria-label="Next slide"
                class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-900 shadow-lg z-20 absolute right-4 top-1/2 -translate-y-1/2 transition">
                <i class="fas fa-chevron-right text-sm"></i>
            </button>

            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5">
                @foreach($heroSlides as $index => $slide)
                <button type="button" onclick="goToHeroSlide({{ $index }})" aria-label="Go to slide {{ $index + 1 }}"
                    class="hero-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-amber-400' : 'w-2.5 bg-white/60 hover:bg-white' }}">
                </button>
                @endforeach
            </div>
        </div>
    </header>

    {{-- Trust & Delivery Bar --}}
    <div class="bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0"><i class="fas fa-hammer"></i></span>
                <div>
                    <p class="font-bold text-slate-900">Handcrafted in Watamu</p>
                    <p class="text-stone-500">Coastal-grade weaves</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0"><i class="fas fa-truck"></i></span>
                <div>
                    <p class="font-bold text-slate-900">Kenya-Wide Delivery</p>
                    <p class="text-stone-500">Coast, Nairobi &amp; beyond</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0"><i class="fas fa-hotel"></i></span>
                <div>
                    <p class="font-bold text-slate-900">Resorts &amp; Villas</p>
                    <p class="text-stone-500">Bulk &amp; custom sizing</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0"><i class="fas fa-tools"></i></span>
                <div>
                    <p class="font-bold text-slate-900">Repair &amp; Reweaving</p>
                    <p class="text-stone-500">Restoration support</p>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto py-14 px-4 sm:px-6">

        {{-- Search & Category Filter --}}
        <div class="mb-8 max-w-5xl mx-auto">
            <form action="{{ route('welcome') }}" method="GET" class="flex flex-col md:flex-row gap-3 bg-white p-3 rounded-2xl shadow-sm border border-stone-200">
                <div class="flex-1 flex items-center bg-stone-50 rounded-xl px-4 py-2.5 border border-stone-100">
                    <svg class="w-4 h-4 text-stone-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="liveSearchInput" name="search" value="{{ request('search') }}" placeholder="Search sofas, sunbeds, dining sets..." class="bg-transparent w-full outline-none text-sm text-slate-700 placeholder:text-stone-400">
                </div>

                <select id="liveCategorySelect" name="category" class="md:w-48 bg-stone-50 rounded-xl px-4 py-2.5 outline-none text-xs font-bold uppercase tracking-wider text-slate-600 border border-stone-100">
                    <option value="All">All Categories</option>
                    @foreach(['Outdoor Set', 'Sunbed', 'Dining', 'Sofa', 'Chairs'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <select id="priceSortSelect" class="md:w-44 bg-stone-50 rounded-xl px-4 py-2.5 outline-none text-xs font-bold uppercase tracking-wider text-slate-600 border border-stone-100">
                    <option value="default">Sort: Featured</option>
                    <option value="asc">Price: Low to High</option>
                    <option value="desc">Price: High to Low</option>
                </select>

                <button type="submit" class="bg-teal-700 text-white px-8 py-3 rounded-xl text-xs font-extrabold uppercase tracking-widest hover:bg-teal-800 transition shadow-sm">
                    Filter
                </button>
            </form>

            {{-- Quick Category Pills --}}
            <div class="flex flex-wrap gap-2 mt-4 justify-center" id="categoryPills">
                @foreach(['All', 'Outdoor Set', 'Sunbed', 'Dining', 'Sofa', 'Chairs'] as $pill)
                <button type="button" data-category="{{ $pill }}"
                    class="cat-pill px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border transition {{ (request('category', 'All') === $pill) ? 'bg-teal-700 text-white border-teal-700' : 'bg-white text-slate-600 border-stone-200 hover:border-teal-600 hover:text-teal-700' }}">
                    {{ $pill }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Products Grid --}}
        <section id="collection" class="scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
                <div>
                    <span class="text-teal-700 font-extrabold uppercase text-xs tracking-widest">Our Catalogue</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Featured Rattan Pieces</h2>
                </div>
                <p class="text-xs text-stone-500">Tap Quick View for details • Custom hotel &amp; villa orders welcome</p>
            </div>

            @php
            $starterProducts = [
            ['name' => 'Coastal Dining & Lounge Set', 'category' => 'Dining', 'price' => 74000, 'stock' => 4, 'image' => asset('logob/20p.png')],
            ['name' => 'Watamu Coastal Lounge Sofa Set', 'category' => 'Outdoor Set', 'price' => 28000, 'stock' => 3, 'image' => asset('logob/30p.png')],
            ['name' => 'Palm Breeze Patio Seating', 'category' => 'Sofa', 'price' => 18000, 'stock' => 5, 'image' => asset('logob/13p.png')],
            ['name' => 'Oceanfront Poolside Sunbed', 'category' => 'Sunbed', 'price' => 24000, 'stock' => 6, 'image' => asset('logob/sunbed.png')],
            ['name' => 'Coastal Dining', 'category' => 'Dining', 'price' => 74000, 'stock' => 2, 'image' => asset('logob/saf.png')],
            ];
            @endphp

            @if(isset($products) && count($products) > 0)
            <div id="productsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                @php $imgUrl = asset('uploads/images/' . $product->image); @endphp
                <article class="product-card relative bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden flex flex-col"
                    data-name="{{ strtolower($product->name) }}"
                    data-category="{{ $product->category }}"
                    data-price="{{ (int) $product->price }}">
                    @if(isset($product->stock) && $product->stock <= 0)
                        <span class="absolute top-4 left-4 z-10 bg-slate-900/90 text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest">Sold Out</span>
                        @elseif(isset($product->stock) && $product->stock <= 2)
                            <span class="absolute top-4 left-4 z-10 bg-amber-500 text-slate-950 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest">Low Stock ({{ $product->stock }})</span>
                            @endif

                            <div class="h-72 bg-stone-100 overflow-hidden">
                                <a href="{{ $imgUrl }}" class="glightbox block h-full w-full">
                                    <img src="{{ $imgUrl }}" class="w-full h-full object-cover hover:scale-105 transition duration-500" loading="lazy" alt="{{ $product->name }}">
                                </a>
                            </div>

                            <div class="p-6 flex-grow flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-center gap-2 mb-2">
                                        <span class="text-[11px] font-extrabold text-teal-700 uppercase tracking-wider bg-teal-50 px-2.5 py-0.5 rounded-md">{{ $product->category }}</span>
                                        <p class="text-lg font-black text-slate-900">KSH {{ number_format($product->price) }}</p>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $product->name }}</h3>
                                    <p class="text-[11px] text-stone-500 font-medium mb-5 flex items-center gap-1.5">
                                        <i class="fas fa-truck text-teal-600"></i> Coast: Next Day • Nairobi &amp; Other Counties: 2–3 Days
                                    </p>
                                </div>

                                <div>
                                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                                        <button type="button"
                                            onclick='openQuickView(@json($product->name), @json($product->category), {{ (int) $product->price }}, {{ (int) ($product->stock ?? 1) }}, @json($imgUrl))'
                                            class="bg-stone-100 hover:bg-stone-200 text-slate-800 font-bold py-3 rounded-xl uppercase text-[11px] tracking-wider transition">
                                            Quick View
                                        </button>
                                        <a href="https://wa.me/254798011415?text={{ urlencode('Hi Watamu Rattan Furniture, I am interested in ' . $product->name . ' (KSH ' . number_format($product->price) . ')') }}"
                                            target="_blank" rel="noopener"
                                            class="text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl uppercase text-[11px] tracking-wider shadow-sm transition">
                                            <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                        </a>
                                    </div>

                                    <div class="border-t border-stone-100 pt-4">
                                        <p class="text-[10px] font-extrabold text-stone-400 uppercase tracking-widest mb-2.5">Questions &amp; Answers</p>
                                        @foreach($product->comments ?? [] as $comment)
                                        <div class="comment-section mb-2.5 text-xs">
                                            <div class="flex justify-between items-start gap-2 mb-1">
                                                <p class="font-bold text-slate-800">{{ $comment->customer_name }}: <span class="font-normal text-slate-600">{{ $comment->comment }}</span></p>
                                                <span class="text-[10px] text-stone-400 whitespace-nowrap">{{ optional($comment->created_at)->diffForHumans() }}</span>
                                            </div>
                                            @if($comment->admin_reply)
                                            <div class="admin-reply py-2">
                                                <div class="flex justify-between items-center gap-2">
                                                    <p class="font-extrabold text-teal-800 uppercase text-[10px]">Watamu Rattan Team</p>
                                                    <span class="text-[10px] text-teal-600">{{ optional($comment->updated_at)->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-slate-700 mt-1">{{ $comment->admin_reply }}</p>
                                            </div>
                                            @endif
                                        </div>
                                        @endforeach

                                        @auth
                                        <form action="{{ route('comment.store', $product->id) }}" method="POST" class="mt-3">
                                            @csrf
                                            <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                                            <textarea name="comment" placeholder="Ask a question about dimensions, weave, or delivery..." required class="w-full text-xs p-3 bg-stone-50 border border-stone-200 rounded-xl h-20 outline-none focus:border-teal-600"></textarea>
                                            <button type="submit" class="mt-2 text-[11px] font-extrabold uppercase text-teal-700 hover:underline tracking-wider">Submit Question</button>
                                        </form>
                                        @else
                                        <div class="mt-3 p-3 bg-stone-50 rounded-xl border border-dashed border-stone-200 text-center">
                                            <p class="text-[11px] text-stone-500 font-medium">
                                                <a href="/login" class="text-teal-700 font-bold underline">Log in</a> to ask a question about this piece.
                                            </p>
                                        </div>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                </article>
                @endforeach
            </div>
            @else
            <div id="productsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($starterProducts as $item)
                <article class="product-card relative bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden flex flex-col"
                    data-name="{{ strtolower($item['name']) }}"
                    data-category="{{ $item['category'] }}"
                    data-price="{{ $item['price'] }}">
                    <div class="h-72 bg-stone-100 overflow-hidden">
                        <a href="{{ $item['image'] }}" class="glightbox block h-full w-full">
                            <img src="{{ $item['image'] }}" class="w-full h-full object-cover hover:scale-105 transition duration-500" loading="lazy" alt="{{ $item['name'] }}">
                        </a>
                    </div>

                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center gap-2 mb-2">
                                <span class="text-[11px] font-extrabold text-teal-700 uppercase tracking-wider bg-teal-50 px-2.5 py-0.5 rounded-md">{{ $item['category'] }}</span>
                                <p class="text-lg font-black text-slate-900">KSH {{ number_format($item['price']) }}</p>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $item['name'] }}</h3>
                            <p class="text-[11px] text-stone-500 font-medium mb-5 flex items-center gap-1.5">
                                <i class="fas fa-truck text-teal-600"></i> Coast: Next Day • Nairobi &amp; Other Counties: 2–3 Days
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button"
                                onclick='openQuickView(@json($item["name"]), @json($item["category"]), {{ $item["price"] }}, {{ $item["stock"] }}, @json($item["image"]))'
                                class="bg-stone-100 hover:bg-stone-200 text-slate-800 font-bold py-3 rounded-xl uppercase text-[11px] tracking-wider transition">
                                Quick View
                            </button>
                            <a href="https://wa.me/254798011415?text={{ urlencode('Hi Watamu Rattan Furniture, I am interested in ' . $item['name'] . ' (KSH ' . number_format($item['price']) . ')') }}"
                                target="_blank" rel="noopener"
                                class="text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl uppercase text-[11px] tracking-wider shadow-sm transition">
                                <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            @endif
        </section>

        {{-- Suggestions Section --}}
        @if(isset($suggestions) && count($suggestions) > 0)
        <section class="mt-20 pt-12 border-t border-stone-200">
            <h3 class="text-sm font-black uppercase tracking-widest mb-6 text-center text-stone-500">You May Also Like</h3>
            <div class="suggestion-container">
                @foreach($suggestions as $suggestion)
                <div class="suggestion-card bg-white rounded-2xl shadow-sm border border-stone-200/80 overflow-hidden p-4">
                    <img src="{{ asset('uploads/images/' . $suggestion->image) }}" alt="{{ $suggestion->name }}" class="h-44 w-full object-cover rounded-xl mb-3.5" loading="lazy">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <p class="text-[10px] font-extrabold text-teal-700 uppercase tracking-wider">{{ $suggestion->category }}</p>
                            <h4 class="font-bold text-sm text-slate-900">{{ $suggestion->name }}</h4>
                        </div>
                        <p class="font-black text-sm text-slate-900 whitespace-nowrap">KSH {{ number_format($suggestion->price) }}</p>
                    </div>
                    <a href="#collection" class="block text-center mt-4 text-[11px] font-bold uppercase tracking-wider py-2.5 bg-stone-100 text-slate-700 rounded-xl hover:bg-teal-50 hover:text-teal-800 transition">View Collection</a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Testimonials --}}
        <section class="py-16 sm:py-20 bg-stone-100/90 border border-stone-200/70 mt-20 rounded-3xl">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
                    <div>
                        <span class="text-teal-700 font-extrabold uppercase text-xs tracking-widest">Client Reviews</span>
                        <h3 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 mt-1.5">What Our Clients Say</h3>
                    </div>
                    <button type="button" onclick="openReviewModal()" class="bg-teal-700 text-white px-6 py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest hover:bg-teal-800 shadow-sm transition">
                        Write a Review
                    </button>
                </div>

                <div class="testimonial-container">
                    @forelse($testimonials ?? [] as $t)
                    <div class="testimonial-card bg-white p-7 rounded-2xl shadow-sm border border-stone-200/70 flex flex-col justify-between">
                        <div>
                            <div class="flex text-amber-400 mb-4 gap-0.5">
                                @for($i = 0; $i < (int) ($t->rating ?? 5); $i++)
                                    <i class="fas fa-star text-sm"></i>
                                    @endfor
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed italic mb-6">"{{ $t->message }}"</p>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-stone-100">
                            <div class="w-10 h-10 bg-teal-50 border border-teal-100 rounded-full flex items-center justify-center text-teal-700">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold uppercase text-xs tracking-wider text-slate-900">{{ $t->name }}</h4>
                                <p class="text-[10px] text-stone-400 font-semibold uppercase mt-0.5">Verified Client</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="w-full text-center py-10 bg-white/70 rounded-2xl border border-dashed border-stone-300">
                        <p class="text-slate-600 font-semibold text-sm">No reviews published yet</p>
                        <p class="text-stone-400 text-xs mt-1">Have you furnished a home, patio, or hotel with us? Share your experience.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Workshop Updates --}}
        <section id="updates" class="py-20 mt-12">
            <div class="text-center mb-12">
                <span class="text-teal-700 font-extrabold uppercase text-xs tracking-widest">Behind the Scenes</span>
                <h3 class="font-display text-3xl font-bold text-slate-900 mt-1.5">Latest from the Workshop</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts ?? [] as $post)
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-stone-200/80 flex flex-col h-full">
                    @if($post->image)
                    <img src="{{ asset('uploads/posts/' . $post->image) }}" class="w-full h-52 object-cover" loading="lazy" alt="{{ $post->title }}">
                    @endif
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <p class="text-[11px] text-teal-700 font-bold uppercase tracking-wider mb-2">{{ optional($post->created_at)->diffForHumans() }}</p>
                            <h4 class="font-bold text-lg text-slate-900 mb-2">{{ $post->title }}</h4>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($post->content, 120) }}</p>
                        </div>
                        <button type="button" onclick="openPostModal('{{ addslashes($post->title) }}', '{{ addslashes($post->content) }}', '{{ $post->image ? asset('uploads/posts/'.$post->image) : '' }}')" class="mt-4 text-left text-teal-700 font-extrabold uppercase text-xs tracking-wider hover:underline">
                            Read Full Update →
                        </button>
                    </div>
                </article>
                @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-dashed border-stone-300">
                    <p class="text-slate-600 font-semibold text-sm">New workshop stories coming soon</p>
                    <p class="text-stone-400 text-xs mt-1">We share custom builds, restoration projects, and hotel deliveries here.</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- Custom / Hotel Bulk Quote Builder --}}
        <section id="quote" class="scroll-mt-24 bg-slate-900 text-white rounded-3xl p-8 sm:p-12 mt-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div>
                    <span class="text-amber-400 font-extrabold uppercase text-xs tracking-widest">Trade &amp; Hospitality</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold mt-2 mb-4">Request a Custom or Hotel Quote</h2>
                    <p class="text-stone-300 text-sm leading-relaxed mb-6">
                        Furnishing a boutique hotel, Airbnb, beach villa, or restaurant patio? Tell us your piece type, quantity, and delivery town and we will send a tailored quote on WhatsApp.
                    </p>
                    <div class="flex flex-wrap gap-3 text-xs text-stone-200">
                        <span class="px-3 py-1.5 rounded-lg bg-white/10"><i class="fas fa-check text-teal-400 mr-1.5"></i>Custom Cushion Fabrics</span>
                        <span class="px-3 py-1.5 rounded-lg bg-white/10"><i class="fas fa-check text-teal-400 mr-1.5"></i>Volume Pricing</span>
                        <span class="px-3 py-1.5 rounded-lg bg-white/10"><i class="fas fa-check text-teal-400 mr-1.5"></i>Watamu • Malindi • Mombasa • Nairobi</span>
                    </div>
                </div>

                <form id="quoteForm" class="bg-white text-slate-800 rounded-2xl p-6 space-y-4 shadow-xl">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" id="quoteName" placeholder="Your Name / Hotel" required class="border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                        <input type="text" id="quoteLocation" placeholder="Delivery Town (e.g. Watamu, Nairobi)" required class="border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <select id="quoteCategory" class="border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                            <option value="Outdoor Set">Outdoor Set</option>
                            <option value="Sunbed">Poolside Sunbeds</option>
                            <option value="Dining">Dining Sets</option>
                            <option value="Sofa">Lounge Sofas</option>
                            <option value="Restoration">Rattan Repair / Reweaving</option>
                        </select>
                        <input type="number" id="quoteQty" min="1" value="4" placeholder="Quantity" required class="border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                    </div>
                    <textarea id="quoteNotes" rows="2" placeholder="Dimensions, cushion color, or timeline notes..." class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600"></textarea>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold uppercase text-xs tracking-widest py-3.5 rounded-xl transition">
                        <i class="fab fa-whatsapp mr-1.5 text-sm"></i> Send Quote Request on WhatsApp
                    </button>
                </form>
            </div>
        </section>

        {{-- About / Heritage --}}
        <section id="about" class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-16 border-t border-stone-200 mt-16">
            <div>
                <span class="text-teal-700 font-extrabold uppercase text-xs tracking-widest">Our Heritage</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 mt-2 mb-5">
                    Rooted in Watamu’s Coastal Craft
                </h2>
                <p class="text-slate-600 leading-relaxed mb-4">
                    Watamu Rattan Furniture is inspired by the coastal rhythm of Watamu and the tradition of hand-crafted furniture. Rooted in the warmth of the Kenyan coast, each piece blends breathable weaves, sturdy frames, and comfortable cushions suited for sun-drenched verandas and hospitality spaces.
                </p>
                <p class="text-slate-600 leading-relaxed">
                    Whether you are furnishing a private beach house, upgrading resort pool decks, or restoring cherished seating, our workshop builds for longevity and everyday comfort.
                </p>
            </div>
            <div class="rounded-3xl overflow-hidden shadow-lg border border-stone-200 bg-white">
                <img src="{{ asset('logob/sofaset.png') }}" alt="Watamu Rattan Craftsmanship" class="w-full h-80 object-cover" loading="lazy">
            </div>
        </section>

        {{-- FAQs --}}
        <section id="faqs" class="py-12 border-t border-stone-200">
            <div class="max-w-3xl mx-auto">
                <h3 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 text-center mb-8">Frequently Asked Questions</h3>
                <div class="space-y-3">
                    <details class="bg-white rounded-2xl border border-stone-200 p-5" open>
                        <summary class="font-bold text-sm text-slate-900 cursor-pointer">Do you deliver outside Watamu and Malindi?</summary>
                        <p class="text-sm text-slate-600 mt-2">Yes. Coast orders typically arrive next day, while Nairobi and other counties usually take 2–3 days depending on order size.</p>
                    </details>
                    <details class="bg-white rounded-2xl border border-stone-200 p-5">
                        <summary class="font-bold text-sm text-slate-900 cursor-pointer">Can you build custom dimensions or hotel bulk sets?</summary>
                        <p class="text-sm text-slate-600 mt-2">Yes. Use the Bulk Quotes section above or WhatsApp us directly with your measurements and cushion preferences.</p>
                    </details>
                    <details class="bg-white rounded-2xl border border-stone-200 p-5">
                        <summary class="font-bold text-sm text-slate-900 cursor-pointer">Do you offer rattan furniture repair and reweaving?</summary>
                        <p class="text-sm text-slate-600 mt-2">Yes, our workshop handles frame touch-ups, reweaving, and cushion refreshes for homes and hospitality properties.</p>
                    </details>
                </div>
            </div>
        </section>

    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-stone-300 py-10 px-4 sm:px-6 mt-12">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logob/logo2.png') }}" alt="Watamu Rattan Logo" class="h-10 w-10 rounded-lg object-contain bg-[#f8f3e8] p-0.5">
                <span>© {{ date('Y') }} Watamu Rattan Furniture. Handcrafted in Kenya.</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="#collection" class="hover:text-white">Collection</a>
                <a href="#quote" class="hover:text-white">Bulk Quotes</a>
                <a href="https://wa.me/254798011415" target="_blank" rel="noopener" class="text-emerald-400 hover:underline">WhatsApp: +254 798 011 415</a>
            </div>
        </div>
    </footer>

    {{-- Quick View Modal --}}
    <div id="quickViewModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeQuickView()">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2">
            <div class="bg-stone-100 h-64 md:h-auto">
                <img id="qvImage" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-2">
                        <span id="qvCategory" class="text-[11px] font-extrabold text-teal-700 uppercase bg-teal-50 px-2.5 py-0.5 rounded-md"></span>
                        <button type="button" onclick="closeQuickView()" class="text-stone-400 hover:text-slate-800 text-lg leading-none">&times;</button>
                    </div>
                    <h3 id="qvTitle" class="text-xl font-black text-slate-900 mt-3"></h3>
                    <p id="qvPrice" class="text-lg font-extrabold text-teal-700 mt-1"></p>
                    <p id="qvStock" class="text-xs font-semibold text-stone-500 mt-2"></p>
                    <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                        Handcrafted coastal rattan weave with supportive seating. Custom cushion fabrics and delivery quotes available.
                    </p>
                </div>
                <div class="mt-6 space-y-2.5">
                    <a id="qvWhatsApp" href="#" target="_blank" rel="noopener" class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition">
                        <i class="fab fa-whatsapp mr-1.5"></i> Order via WhatsApp
                    </a>
                    <button type="button" onclick="closeQuickView()" class="w-full bg-stone-100 hover:bg-stone-200 text-slate-700 font-bold py-2.5 rounded-xl text-xs uppercase tracking-wider transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Review Modal --}}
    <div id="reviewModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeReviewModal()">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black text-slate-900">Write a Review</h3>
                <button type="button" onclick="closeReviewModal()" class="text-stone-400 hover:text-slate-800 text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('testimonial.store') }}" method="POST" class="space-y-4">
                @csrf
                @guest
                <input type="text" name="customer_name" placeholder="Your Name" required class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                @endguest
                <select name="rating" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                    <option value="5">5 Stars — Excellent</option>
                    <option value="4">4 Stars — Very Good</option>
                    <option value="3">3 Stars — Good</option>
                </select>
                <textarea name="content" rows="3" placeholder="Share how the furniture looks in your space..." required class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-600"></textarea>
                <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-extrabold uppercase text-xs tracking-widest py-3 rounded-xl transition">
                    Submit for Approval
                </button>
            </form>
        </div>
    </div>

    {{-- Workshop Post Modal --}}
    <div id="postModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closePostModal()">
        <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl">
            <img id="postModalImg" src="" alt="" class="w-full h-56 object-cover hidden">
            <div class="p-6">
                <div class="flex justify-between items-start gap-3 mb-3">
                    <h3 id="postModalTitle" class="text-xl font-black text-slate-900"></h3>
                    <button type="button" onclick="closePostModal()" class="text-stone-400 hover:text-slate-800 text-xl leading-none">&times;</button>
                </div>
                <p id="postModalContent" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script>
        GLightbox({
            selector: '.glightbox'
        });

        // Hero Slider
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let heroIdx = 0;

        function goToHeroSlide(idx) {
            if (!slides.length) return;
            heroIdx = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => {
                const active = i === heroIdx;
                s.classList.toggle('opacity-100', active);
                s.classList.toggle('z-10', active);
                s.classList.toggle('relative', active);
                s.classList.toggle('opacity-0', !active);
                s.classList.toggle('z-0', !active);
                s.classList.toggle('absolute', !active);
                s.classList.toggle('inset-0', !active);
                s.classList.toggle('pointer-events-none', !active);
            });
            dots.forEach((d, i) => {
                d.className = 'hero-dot h-2.5 rounded-full transition-all duration-300 ' +
                    (i === heroIdx ? 'w-7 bg-amber-400' : 'w-2.5 bg-white/60 hover:bg-white');
            });
        }

        function nextHeroSlide() {
            goToHeroSlide(heroIdx + 1);
        }

        function prevHeroSlide() {
            goToHeroSlide(heroIdx - 1);
        }
        setInterval(nextHeroSlide, 6000);

        // Live Filter + Sort
        const grid = document.getElementById('productsGrid');
        const searchInput = document.getElementById('liveSearchInput');
        const catSelect = document.getElementById('liveCategorySelect');
        const sortSelect = document.getElementById('priceSortSelect');
        const pills = document.querySelectorAll('.cat-pill');

        function applyCatalogueFilters() {
            if (!grid) return;
            const q = (searchInput?.value || '').trim().toLowerCase();
            const cat = catSelect?.value || 'All';
            const sort = sortSelect?.value || 'default';
            const cards = Array.from(grid.querySelectorAll('.product-card'));

            cards.forEach(card => {
                const name = card.dataset.name || '';
                const cardCat = card.dataset.category || '';
                const matchSearch = !q || name.includes(q) || cardCat.toLowerCase().includes(q);
                const matchCat = cat === 'All' || cardCat === cat;
                card.style.display = (matchSearch && matchCat) ? '' : 'none';
            });

            if (sort !== 'default') {
                cards.sort((a, b) => {
                    const pa = Number(a.dataset.price || 0);
                    const pb = Number(b.dataset.price || 0);
                    return sort === 'asc' ? pa - pb : pb - pa;
                });
                cards.forEach(c => grid.appendChild(c));
            }
        }

        pills.forEach(pill => {
            pill.addEventListener('click', () => {
                const selected = pill.dataset.category;
                if (catSelect) catSelect.value = selected;
                pills.forEach(p => {
                    const isActive = p.dataset.category === selected;
                    p.className = 'cat-pill px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border transition ' +
                        (isActive ? 'bg-teal-700 text-white border-teal-700' : 'bg-white text-slate-600 border-stone-200 hover:border-teal-600 hover:text-teal-700');
                });
                applyCatalogueFilters();
            });
        });
        searchInput?.addEventListener('input', applyCatalogueFilters);
        catSelect?.addEventListener('change', applyCatalogueFilters);
        sortSelect?.addEventListener('change', applyCatalogueFilters);

        // Quick View Modal
        function openQuickView(name, category, price, stock, imgUrl) {
            document.getElementById('qvTitle').textContent = name;
            document.getElementById('qvCategory').textContent = category;
            document.getElementById('qvPrice').textContent = 'KSH ' + Number(price).toLocaleString();
            document.getElementById('qvStock').textContent = stock > 0 ? `${stock} in stock — ready for dispatch` : 'Currently sold out (custom build available)';
            const img = document.getElementById('qvImage');
            img.src = imgUrl;
            img.alt = name;
            const msg = encodeURIComponent(`Hi Watamu Rattan Furniture, I would like to order ${name} (KSH ${Number(price).toLocaleString()}).`);
            document.getElementById('qvWhatsApp').href = `https://wa.me/254798011415?text=${msg}`;
            document.getElementById('quickViewModal').classList.remove('hidden');
        }

        function closeQuickView() {
            document.getElementById('quickViewModal').classList.add('hidden');
        }

        // Review & Post Modals
        function openReviewModal() {
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }

        function openPostModal(title, content, imgUrl) {
            document.getElementById('postModalTitle').textContent = title;
            document.getElementById('postModalContent').textContent = content;
            const img = document.getElementById('postModalImg');
            if (imgUrl) {
                img.src = imgUrl;
                img.classList.remove('hidden');
            } else {
                img.classList.add('hidden');
            }
            document.getElementById('postModal').classList.remove('hidden');
        }

        function closePostModal() {
            document.getElementById('postModal').classList.add('hidden');
        }

        // Quote WhatsApp Builder
        document.getElementById('quoteForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('quoteName').value.trim();
            const loc = document.getElementById('quoteLocation').value.trim();
            const cat = document.getElementById('quoteCategory').value;
            const qty = document.getElementById('quoteQty').value;
            const notes = document.getElementById('quoteNotes').value.trim();
            const text = encodeURIComponent(
                `Hello Watamu Rattan Furniture, quote request from ${name}:\n• Category: ${cat}\n• Quantity: ${qty}\n• Delivery: ${loc}\n• Notes: ${notes || 'None'}`
            );
            window.open(`https://wa.me/254798011415?text=${text}`, '_blank', 'noopener');
        });
    </script>
</body>

</html>