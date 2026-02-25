<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watamu Outdoor Rattan Furniture | Handcrafted Coastal Elegance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        html {
            scroll-behavior: smooth;
        }

        .comment-section {
            background: #fdfdfd;
            border-radius: 12px;
            padding: 12px;
            margin-top: 15px;
            border: 1px solid #f1f1f1;
        }

        .admin-reply {
            margin-left: 15px;
            border-left: 3px solid #0d9488;
            padding-left: 12px;
            margin-top: 10px;
            background: #f0fdfa;
            border-radius: 0 8px 8px 0;
        }

        .product-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .testimonial-container,
        .suggestion-container {
            scrollbar-width: none;
            -ms-overflow-style: none;
            display: flex;
            overflow-x: auto;
            gap: 1.5rem;
            padding-bottom: 2rem;
            scroll-snap-type: x mandatory;
        }

        .testimonial-container::-webkit-scrollbar,
        .suggestion-container::-webkit-scrollbar {
            display: none;
        }

        .testimonial-card,
        .suggestion-card {
            min-width: 320px;
            flex-shrink: 0;
            scroll-snap-align: center;
        }

        #postModal.hidden,
        #reviewModal.hidden {
            display: none;
        }
    </style>
</head>

<body class="bg-stone-50 text-gray-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('logob/logo2.png') }}" alt="Logo" class="h-12 w-auto">
                <span class="text-xl font-black text-teal-700 uppercase hidden sm:block">Watamu Rattan Furniture</span>
            </a>

            <div class="hidden md:flex items-center gap-6">
                <a href="/" class="text-[10px] font-black uppercase tracking-widest hover:text-teal-600">Home</a>
                <a href="#collection" class="text-[10px] font-black uppercase tracking-widest hover:text-teal-600">Shop</a>
                <a href="#updates" class="text-[10px] font-black uppercase tracking-widest hover:text-teal-600">Updates</a>
                <a href="#about" class="text-[10px] font-black uppercase tracking-widest hover:text-teal-600">About</a>
                <a href="#faqs" class="text-[10px] font-black uppercase tracking-widest hover:text-teal-600">FAQs</a>
            </div>

            <div class="flex items-center gap-4">
                {{-- Basket Icon --}}
                <a href="{{ route('cart.index') }}" class="relative p-2 bg-stone-100 rounded-lg hover:bg-teal-50 transition group">
                    <svg class="w-5 h-5 text-gray-700 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @if(session('cart') && count(session('cart')) > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-black w-4 h-4 flex items-center justify-center rounded-full shadow-sm">
                        {{ count(session('cart')) }}
                    </span>
                    @endif
                </a>

                <a href="/login" class="px-4 py-2 bg-stone-100 text-gray-700 rounded-lg text-[10px] font-black uppercase hover:bg-teal-50">My Account</a>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div id="msg" class="fixed top-24 right-5 z-50 bg-teal-600 text-white px-6 py-3 rounded-xl shadow-2xl">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('msg').style.display = 'none';
        }, 4000);
    </script>
    @endif

    <header class="bg-teal-700 py-24 text-center text-white relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-5xl font-extrabold mb-4 tracking-tighter">Coastal Elegance</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">Sustainable, premium outdoor rattan furniture designed for Kenya.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-12 px-6">

        {{-- Filter Section --}}
        <div class="mb-12 max-w-5xl mx-auto">
            <form action="{{ route('welcome') }}" method="GET" class="flex flex-col md:flex-row gap-3 bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex-1 flex items-center bg-gray-50 rounded-xl px-4 py-2">
                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="bg-transparent w-full outline-none text-sm">
                </div>
                <select name="category" class="md:w-48 bg-gray-50 rounded-xl px-4 py-2 outline-none text-[10px] font-black uppercase tracking-widest text-gray-500 border-none">
                    <option value="All">All Items</option>
                    @foreach(['Outdoor Set', 'Sunbed', 'Dining', 'Sofa', 'Chairs'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-teal-700 text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-teal-800 transition shadow-md">Filter</button>
            </form>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10" id="collection">
            @foreach($products as $product)
            <div class="product-card ...">
                {{--
           I have removed the @if($product->stock <= 3) block from here.
           Only the "Sold Out" badge remains if stock is 0.
        --}}
                @if($product->stock <= 0)
                    <div class="absolute top-4 left-4 z-10 bg-gray-800 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Sold Out
            </div>
            @endif

            {{-- Image and Price code follows --}}

            {{-- The rest of your card code (image, name, price) follows here --}}

            <div class="h-80 bg-gray-200 overflow-hidden cursor-zoom-in">
                <a href="{{ asset('uploads/images/' . $product->image) }}" class="glightbox">
                    <img src="{{ asset('uploads/images/' . $product->image) }}"
                        class="w-full h-full object-cover hover:scale-110 transition duration-500"
                        loading="lazy"
                        alt="{{ $product->name }}">
                </a>
            </div>

            <div class="p-8 flex-grow">
                <div class="flex justify-between items-start mb-1">
                    <span class="text-[10px] font-black text-teal-600 uppercase tracking-widest">{{ $product->category }}</span>
                    <p class="text-xl font-black">KSH {{ number_format($product->price) }}</p>
                </div>
                <p class="text-[9px] text-gray-400 uppercase font-bold mb-4 flex items-center gap-1">
                    <svg class="w-3 h-3 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 011 1v2.5a1.5 1.5 0 01-3 0V17h2m3-3h3a2 2 0 012 2v2a2 2 0 01-2 2h-1m-4-4h4m-8-4V9h3"></path>
                    </svg>
                    Nairobi & Other Counties: 2-3 Days | Coast: Next Day
                </p>
                <h4 class="text-2xl font-bold mb-4">{{ $product->name }}</h4>
                <a href="https://wa.me/254798011415?text={{ urlencode('Hi Watamu Rattan Furniture, I am interested in ' . $product->name) }}" target="_blank" class="block text-center bg-green-500 text-white font-black py-4 rounded-xl uppercase text-sm mb-6 shadow-md hover:bg-green-600 transition">Order via WhatsApp</a>

                <div class="border-t pt-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Questions & Answers</p>
                    @foreach($product->comments as $comment)
                    <div class="comment-section mb-3 p-3 text-xs">
                        <div class="flex justify-between items-start mb-1">
                            <p class="font-bold text-gray-800">{{ $comment->customer_name }}: <span class="font-normal text-gray-600">{{ $comment->comment }}</span></p>
                            <span class="text-[8px] text-gray-400 uppercase whitespace-nowrap">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>

                        @if($comment->admin_reply)
                        <div class="admin-reply p-2 mt-2">
                            <div class="flex justify-between items-center">
                                <p class="font-black text-teal-700 uppercase text-[9px]">Watamu Rattan Furniture Team</p>
                                <span class="text-[8px] text-teal-400 font-bold uppercase">{{ $comment->updated_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 mt-1">{{ $comment->admin_reply }}</p>
                        </div>
                        @endif
                    </div>
                    @endforeach

                    @auth
                    <form action="{{ route('comment.store', $product->id) }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                        <textarea name="comment" placeholder="Ask a question as {{ Auth::user()->name }}..." required class="w-full text-xs p-3 bg-stone-50 border border-stone-100 rounded-xl h-20 outline-none focus:ring-1 focus:ring-teal-500"></textarea>
                        <button type="submit" class="mt-2 text-[10px] font-black uppercase text-teal-700 hover:underline tracking-widest">Submit Question</button>
                    </form>
                    @else
                    <div class="mt-4 p-3 bg-stone-50 rounded-xl border border-dashed border-stone-200 text-center">
                        <p class="text-[10px] text-gray-400 uppercase font-bold">Please <a href="/login" class="text-teal-600 underline">Login</a> to ask a question</p>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
        </div>

        {{-- Suggestions Section --}}
        @if(isset($suggestions) && count($suggestions) > 0)
        <section class="mt-24 pt-12 border-t border-gray-100">
            <h3 class="text-xl font-black uppercase tracking-widest mb-8 text-center text-gray-400">You May Also Like😍</h3>
            <div class="suggestion-container">
                @foreach($suggestions as $suggestion)
                <div class="suggestion-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-4">
                    <img src="{{ asset('uploads/images/' . $suggestion->image) }}" class="h-48 w-full object-cover rounded-lg mb-4" loading="lazy">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-[10px] font-black text-teal-600 uppercase">{{ $suggestion->category }}</p>
                            <h5 class="font-bold text-sm">{{ $suggestion->name }}</h5>
                        </div>
                        <p class="font-black text-sm">KSH {{ number_format($suggestion->price) }}</p>
                    </div>
                    <a href="#collection" class="block text-center mt-4 text-[10px] font-bold uppercase py-2 bg-stone-100 rounded-lg hover:bg-teal-50">View Details</a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Testimonials --}}
        <section class="py-24 bg-stone-100 mt-20 rounded-3xl mx-6">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <span class="text-teal-600 font-black uppercase text-xs tracking-widest">Reviews</span>
                        <h3 class="text-4xl font-black mt-2">What Our Clients Say</h3>
                    </div>
                    <button onclick="openReviewModal()" class="bg-teal-700 text-white px-8 py-4 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-teal-800 shadow-lg transition-all">Write a Review</button>
                </div>

                <div class="testimonial-container">
                    @forelse($testimonials ?? [] as $t)
                    <div class="testimonial-card bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex text-yellow-400 mb-4">
                            @for($i = 0; $i < $t->rating; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                @endfor
                        </div>
                        <p class="text-gray-600 italic mb-8">"{{ $t->message }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center text-teal-600"><i class="fas fa-user"></i></div>
                            <div>
                                <h4 class="font-black uppercase text-[10px] tracking-widest text-teal-700 leading-none">{{ $t->name }}</h4>
                                <p class="text-[8px] text-gray-400 font-bold uppercase mt-1">Verified Client</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="w-full text-center py-10">
                        <p class="text-gray-400 italic">No reviews yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Workshop Updates --}}
        <section id="updates" class="py-24 border-t border-gray-100 mt-20">
            <div class="text-center mb-12">
                <span class="text-teal-600 font-black uppercase text-xs tracking-widest">Live Updates</span>
                <h3 class="text-3xl font-black mt-2">Latest from the Workshop</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts ?? [] as $post)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col h-full">
                    @if($post->image)
                    <img src="{{ asset('uploads/posts/' . $post->image) }}" class="w-full h-56 object-cover" loading="lazy" alt="{{ $post->title }}">
                    @endif
                    <div class="p-6 flex-grow">
                        <p class="text-[10px] text-teal-600 font-bold uppercase tracking-tighter mb-2">Posted {{ $post->created_at->diffForHumans() }}</p>
                        <h4 class="font-bold text-lg mb-3">{{ $post->title }}</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($post->content, 120) }}</p>
                        <button onclick="openPostModal('{{ addslashes($post->title) }}', '{{ addslashes($post->content) }}', '{{ $post->image ? asset('uploads/posts/'.$post->image) : '' }}')" class="mt-3 text-teal-600 font-black uppercase text-[10px] tracking-widest hover:underline">Read More →</button>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-10 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <p class="text-gray-400 italic">Check back soon!</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- About --}}
        <section id="about" class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center py-24 border-t border-gray-100 mt-20">
            <div>
                <span class="text-teal-600 font-black uppercase text-xs tracking-widest">Our Heritage</span>
                <h3 class="text-xs text-gray-600 uppercase tracking-widest font-medium mt-1">Watamu Rattan Furniture is inspired by the rich coastal culture of Watamu and the timeless tradition of hand-crafted furniture. Rooted in the warmth of the Kenyan coast, our designs reflect a lifestyle shaped by nature, community, and craftsmanship.

                    We draw inspiration from the ocean breeze, natural materials, and generations of artisans who value quality, patience, and detail. Each piece is carefully made using rattan and locally inspired techniques, blending traditional skills with modern comfort.

                    Our heritage is not just about furniture — it’s about creating spaces that feel relaxed, natural, and connected to the coast..</h3>
                <p class="text-gray-600 leading-relaxed mb-6">Handmade by using sustainable rattan designed to withstand the tropical sun and coastal humidity.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-6 bg-white border rounded-2xl text-center shadow-sm">
                        <p class="text-2xl font-black text-teal-700">100%</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase">Artisan Made</p>
                    </div>
                    <div class="p-6 bg-white border rounded-2xl text-center shadow-sm">
                        <p class="text-2xl font-black text-teal-700">Kenya</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase">Local Craft</p>
                    </div>
                </div>
            </div>
            <img src="{{ asset('logob/sofaset.png') }}" class="rounded-3xl shadow-2xl h-96 w-full object-cover border-8 border-white" loading="lazy">
        </section>

        {{-- FAQs --}}
        <section id="faqs" class="py-24 max-w-3xl mx-auto">
            <h3 class="text-3xl font-black text-center mb-12 uppercase tracking-tighter italic">Common Questions</h3>
            <div class="space-y-4">
                <details class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm cursor-pointer">
                    <summary class="font-bold flex justify-between items-center list-none uppercase text-xs">Do you deliver outside Watamu? <span class="group-open:rotate-180 transition-transform">▼</span></summary>
                    <p class="mt-4 text-sm text-gray-600">Yes! We deliver across Kenya, including Nairobi, Mombasa, and Kisumu.</p>
                </details>
                <details class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm cursor-pointer">
                    <summary class="font-bold flex justify-between items-center list-none uppercase text-xs">What payment methods do you accept? <span class="group-open:rotate-180 transition-transform">▼</span></summary>
                    <p class="mt-4 text-sm text-gray-600">We accept M-Pesa (Lipa na M-Pesa) and Bank Transfers.</p>
                </details>
            </div>
        </section>

    </main>

    <footer class="bg-[#0f172a] text-white py-20">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-16">
            <div>
                <h4 class="text-xl font-black uppercase mb-6 text-teal-400">About Us</h4>
                <p class="text-gray-400 text-sm leading-relaxed">Handcrafted rattan furniture made locally in Watamu, inspired by coastal living and built to last. Perfect for villas, beach homes, hotels & lovers of natural design.</p>
            </div>
            <div>
                <h4 class="text-xl font-black uppercase mb-6">Quick Links</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li><a href="#collection" class="hover:text-teal-400 transition">Our Collection</a></li>
                    <li><a href="#updates" class="hover:text-teal-400 transition">Workshop Updates</a></li>
                    <li><a href="#about" class="hover:text-teal-400 transition">Our Heritage</a></li>
                    <li><a href="#faqs" class="hover:text-teal-400 transition">FAQs</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xl font-black uppercase mb-6">Contact Us</h4>
                <p class="text-gray-400 text-sm mb-6 italic">Visit our workshop along Gede Watamu Rd, Watamu.</p>
                <div class="flex gap-4">
                    <a href="https://wa.me/254798011415" class="w-12 h-12 rounded-full bg-gray-800 flex items-center justify-center hover:bg-green-500 transition-all"><i class="fab fa-whatsapp text-xl"></i></a>
                    <a href="tel:+254798011415" class="w-12 h-12 rounded-full bg-gray-800 flex items-center justify-center hover:bg-teal-600 transition-all"><i class="fas fa-phone text-lg"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center text-gray-600 text-[10px] mt-20 uppercase font-black tracking-widest border-t border-gray-800 pt-10">
            &copy; {{ date('Y') }} Watamu Outdoor Rattan Furniture. Handcrafted in Kenya.
        </div>
    </footer>

    {{-- Floating Buttons --}}
    <a href="https://wa.me/254798011415" target="_blank" class="fixed bottom-10 left-10 z-50 flex items-center justify-center w-16 h-16 bg-[#25D366] text-white rounded-full shadow-2xl hover:scale-110 transition-all border-4 border-white">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.588-5.946 0-6.556 5.332-11.888 11.888-11.888 3.176 0 6.161 1.237 8.404 3.48 2.245 2.244 3.481 5.229 3.481 8.406 0 6.557-5.332 11.89-11.888 11.89-2.015 0-3.991-.511-5.741-1.482l-6.143 1.613zm5.883-4.758c1.483.879 3.243 1.346 5.042 1.346 5.463 0 9.908-4.444 9.908-9.907 0-2.646-1.03-5.131-2.903-7.005-1.871-1.871-4.358-2.903-7.004-2.903-5.463 0-9.907 4.445-9.907 9.908 0 1.935.565 3.823 1.631 5.461l-.101.161-1.069 3.903 4.001-1.051.171-.093z" />
        </svg>
    </a>
    <a href="tel:+254798011415" class="fixed bottom-10 right-10 z-50 flex items-center justify-center w-16 h-16 bg-teal-700 text-white rounded-full shadow-2xl hover:scale-110 transition-all border-4 border-white">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
        </svg>
    </a>

    {{-- Review Modal --}}
    <div id="reviewModal" class="hidden fixed inset-0 bg-black/60 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative">
            <button onclick="closeReviewModal()" class="absolute top-4 right-4 text-gray-400 hover:text-black">✕</button>
            <h3 class="text-2xl font-black mb-2 text-teal-900 uppercase italic">Review Us</h3>
            @auth
            <form action="{{ route('testimonial.store') }}" method="POST">
                @csrf
                <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                <div class="mb-4">
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Rating</label>
                    <div class="flex gap-2" id="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" onclick="setRating({{ $i }})" class="star-btn text-yellow-400"><i class="fas fa-star text-2xl"></i></button>
                            @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating-input" value="5">
                </div>
                <div class="mb-6"><textarea name="content" required rows="4" class="w-full bg-stone-50 border-none rounded-xl p-4 outline-none focus:ring-2 focus:ring-teal-500" placeholder="Your review..."></textarea></div>
                <button type="submit" class="w-full bg-teal-700 text-white font-black py-4 rounded-xl uppercase text-sm shadow-md hover:bg-teal-800 transition">Submit Review</button>
            </form>
            @else
            <div class="text-center py-10">
                <p class="text-gray-500 mb-6">Login to review.</p><a href="/login" class="bg-teal-700 text-white px-8 py-3 rounded-xl font-black uppercase text-[10px]">Login Now</a>
            </div>
            @endauth
        </div>
    </div>

    {{-- Post Modal --}}
    <div id="postModal" class="hidden fixed inset-0 bg-black/80 z-[100] flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl relative">
            <button onclick="closePostModal()" class="absolute top-4 right-4 bg-black/10 hover:bg-black/20 w-8 h-8 rounded-full flex items-center justify-center transition">✕</button>
            <div id="modalImageContainer"></div>
            <div class="p-8">
                <h3 id="modalTitle" class="text-3xl font-black mb-4"></h3>
                <div class="text-gray-600 leading-relaxed overflow-y-auto max-h-60" id="modalContent"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <script>
        const lightbox = GLightbox({
            selector: '.glightbox'
        });

        function openPostModal(title, content, imageUrl) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalContent').innerText = content;
            const imgContainer = document.getElementById('modalImageContainer');
            imgContainer.innerHTML = imageUrl ? `<img src="${imageUrl}" class="w-full h-72 object-cover">` : '';
            document.getElementById('postModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePostModal() {
            document.getElementById('postModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openReviewModal() {
            document.getElementById('reviewModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function setRating(val) {
            document.getElementById('rating-input').value = val;
            const stars = document.querySelectorAll('.star-btn');
            stars.forEach((star, index) => {
                if (index < val) {
                    star.classList.add('text-yellow-400');
                    star.classList.remove('text-gray-300');
                } else {
                    star.classList.add('text-gray-300');
                    star.classList.remove('text-yellow-400');
                }
            });
        }
        setRating(5);
    </script>
</body>

</html>