<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ asset('logob/logo2.png') }}"
                    alt="Watamu Rattan Furniture Logo"
                    class="h-14 w-24 rounded-lg object-contain bg-[#f8f3e8] p-1 border border-stone-200 shadow-sm shrink-0">
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">
                        {{ __('Watamu Rattan Furniture Admin Panel') }}
                    </h2>
                    <p class="text-xs text-gray-500">Inventory, workshop updates, reviews &amp; customer inquiries</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <a href="#inventory" class="px-3 py-1.5 rounded-lg bg-teal-50 text-teal-700 border border-teal-200 hover:bg-teal-100 transition">+ Add Piece</a>
                <a href="#stock" class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 border border-gray-200 hover:bg-gray-200 transition">Stock</a>
                <a href="#updates" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">Workshop</a>
                <a href="#reviews" class="px-3 py-1.5 rounded-lg bg-orange-50 text-orange-700 border border-orange-200 hover:bg-orange-100 transition">Reviews</a>
                <a href="#inquiries" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 transition">Inquiries</a>
            </div>
        </div>
    </x-slot>

    @php
    $allItems = collect($items ?? []);
    $totalItems = $allItems->count();
    $lowStockCount = $allItems->filter(fn($i) => isset($i->stock) && $i->stock <= 2)->count();
        $pendingReviewsCount = collect($testimonials ?? [])->filter(fn($t) => !$t->is_approved)->count();
        $totalInquiriesCount = $allItems->sum(fn($i) => collect($i->comments ?? [])->count());
        $unrepliedCount = $allItems->sum(fn($i) => collect($i->comments ?? [])->filter(fn($c) => empty($c->admin_reply))->count());
        @endphp

        <div class="py-10 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                @if(session('success'))
                <div class="p-4 bg-green-600 text-white font-bold rounded-lg shadow-lg">
                    ✅ {{ session('success') }}
                </div>
                @endif

                {{-- KPI Summary Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="#stock" class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:border-teal-400 transition">
                        <p class="text-[11px] font-black uppercase text-gray-500 tracking-wider">Total Pieces</p>
                        <p class="text-3xl font-black text-teal-700 mt-1">{{ $totalItems }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Active catalogue items</p>
                    </a>

                    <a href="#stock" onclick="document.getElementById('stockFilter').value='low'; filterInventory();" class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:border-red-400 transition">
                        <p class="text-[11px] font-black uppercase text-gray-500 tracking-wider">Low Stock Alerts</p>
                        <p class="text-3xl font-black {{ $lowStockCount > 0 ? 'text-red-600' : 'text-green-600' }} mt-1">{{ $lowStockCount }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Items with ≤ 2 in stock</p>
                    </a>

                    <a href="#reviews" class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:border-orange-400 transition">
                        <p class="text-[11px] font-black uppercase text-gray-500 tracking-wider">Pending Reviews</p>
                        <p class="text-3xl font-black {{ $pendingReviewsCount > 0 ? 'text-orange-600' : 'text-gray-800' }} mt-1">{{ $pendingReviewsCount }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Awaiting approval</p>
                    </a>

                    <a href="#inquiries" class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm hover:border-blue-400 transition">
                        <p class="text-[11px] font-black uppercase text-gray-500 tracking-wider">Inquiries</p>
                        <p class="text-3xl font-black text-blue-700 mt-1">{{ $totalInquiriesCount }}</p>
                        <p class="text-[11px] {{ $unrepliedCount > 0 ? 'text-blue-600 font-bold' : 'text-gray-400' }} mt-1">
                            {{ $unrepliedCount }} awaiting reply
                        </p>
                    </a>
                </div>

                {{-- Add New Furniture Piece --}}
                <div id="inventory" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200 scroll-mt-20">
                    <h3 class="font-black text-lg mb-6 text-teal-700 uppercase">Add New Furniture Piece</h3>
                    <form action="{{ route('furniture.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <input type="text" name="name" placeholder="Name" required class="border p-2 rounded-lg">
                            <select name="category" class="border p-2 rounded-lg">
                                <option value="Outdoor Set">Outdoor Set</option>
                                <option value="Sunbed">Sunbed</option>
                                <option value="Dining">Dining</option>
                                <option value="Sofa">Sofa</option>
                                <option value="Chairs">Chairs</option>
                            </select>
                            <div class="relative">
                                <input type="text" id="price_display" placeholder="Price (KSH)" required class="border p-2 rounded-lg w-full">
                                <input type="hidden" name="price" id="real_price">
                            </div>
                            <input type="number" name="stock" min="0" placeholder="Stock" required class="border p-2 rounded-lg">
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 bg-gray-50 rounded-lg mb-4 border border-dashed border-gray-300">
                            <input type="file" name="image" id="newItemImage" accept="image/*" class="text-xs">
                            <img id="newItemPreview" src="" alt="Preview" class="hidden w-16 h-16 object-cover rounded-lg border shadow-sm">
                            <span id="newItemHint" class="text-[11px] text-gray-400">Optional: upload a clear product photo (JPG, PNG, WEBP).</span>
                        </div>
                        <button type="submit" class="w-full bg-teal-600 text-white py-4 rounded-xl font-black uppercase border-2 border-teal-800 hover:bg-teal-700 transition-all">
                            ➕ Save to Inventory
                        </button>
                    </form>
                </div>

                {{-- Current Stock --}}
                <div id="stock" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200 scroll-mt-20">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                        <h3 class="font-black text-gray-800 uppercase">Current Stock</h3>
                        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                            <select id="stockFilter" class="border p-2 rounded-lg text-xs font-bold uppercase text-gray-600">
                                <option value="all">All Stock</option>
                                <option value="low">Low Stock (≤ 2)</option>
                                <option value="out">Out of Stock (0)</option>
                            </select>
                            <input type="text" id="inventorySearch" placeholder="🔍 Search items..." class="border p-2 rounded-lg text-sm w-full sm:w-64">
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left" id="inventoryTable">
                            <thead>
                                <tr class="bg-gray-100 text-[10px] font-black uppercase">
                                    <th class="p-3 border">Preview</th>
                                    <th class="p-3 border">Item Name</th>
                                    <th class="p-3 border">Category</th>
                                    <th class="p-3 border">Price</th>
                                    <th class="p-3 border">Stock</th>
                                    <th class="p-3 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items ?? [] as $item)
                                <tr class="inventory-row border-b hover:bg-gray-50" data-stock="{{ (int) $item->stock }}">
                                    <td class="p-3 border">
                                        @if($item->image)
                                        <img src="{{ asset('uploads/images/' . $item->image) }}" alt="{{ $item->name }}" class="w-16 h-16 object-cover rounded shadow-sm">
                                        @endif
                                    </td>
                                    <td class="p-3 border font-bold search-name text-sm">{{ $item->name }}</td>
                                    <td class="p-3 border text-xs text-teal-600 font-bold uppercase search-category">{{ $item->category }}</td>
                                    <td class="p-3 border text-sm">KSH {{ number_format($item->price) }}</td>
                                    <td class="p-3 border">
                                        <span class="px-2 py-1 rounded text-[10px] font-black {{ $item->stock <= 0 ? 'bg-gray-900 text-white' : ($item->stock <= 2 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600') }}">
                                            {{ $item->stock <= 0 ? 'OUT OF STOCK' : $item->stock . ' IN STOCK' }}
                                        </span>
                                    </td>
                                    <td class="p-3 border">
                                        <div class="flex gap-3">
                                            <a href="{{ route('furniture.edit', $item->id) }}" class="text-blue-600 font-bold text-xs uppercase underline">Edit</a>
                                            <form action="{{ route('furniture.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete item?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 font-bold text-xs uppercase underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-sm text-gray-500 border">No furniture items in inventory yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Post Workshop Update --}}
                <div id="updates" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200 scroll-mt-20">
                    <h3 class="font-black text-indigo-700 uppercase mb-6">Post Workshop Update</h3>
                    <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="text" name="title" placeholder="News Title" required class="w-full border p-2 rounded-lg">
                        <textarea name="content" rows="2" placeholder="Describe the news..." required class="w-full border p-2 rounded-lg"></textarea>
                        <div class="flex flex-wrap items-center gap-4">
                            <input type="file" name="image" class="text-xs">
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-black uppercase border-2 border-indigo-900 shadow-md hover:bg-indigo-700 transition">
                                📢 Post Update
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Pending Reviews Approval --}}
                <div id="reviews" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200 scroll-mt-20">
                    <h3 class="font-black text-orange-600 uppercase mb-6">Pending Reviews Approval</h3>
                    <div class="space-y-4">
                        @forelse($testimonials ?? [] as $t)
                        <div class="p-4 border rounded-lg flex flex-col sm:flex-row justify-between sm:items-center gap-4 {{ !$t->is_approved ? 'bg-orange-50 border-orange-200' : 'bg-gray-50' }}">
                            <div>
                                <p class="text-sm font-bold">{{ $t->name }} <span class="text-orange-500">({{ $t->rating }}★)</span></p>
                                <p class="text-xs italic text-gray-600">"{{ $t->message }}"</p>
                                @if(!$t->is_approved)
                                <span class="text-[10px] font-black text-orange-600 uppercase">Status: Awaiting Approval</span>
                                @else
                                <span class="text-[10px] font-black text-green-600 uppercase">Status: Live on Homepage</span>
                                @endif
                            </div>
                            <div class="flex gap-3 shrink-0">
                                @if(!$t->is_approved)
                                <form action="{{ route('admin.testimonials.approve', $t->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded font-black text-[10px] uppercase border-2 border-green-800 hover:bg-green-700">
                                        Approve
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.testimonials.delete', $t->id) }}" method="POST" onsubmit="return confirm('Delete review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded font-black text-[10px] uppercase border-2 border-red-800 hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-500">No reviews found to moderate.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Inquiries & Comments --}}
                <div id="inquiries" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200 scroll-mt-20">
                    <h3 class="font-black text-blue-700 uppercase mb-6">Inquiries &amp; Comments</h3>
                    <div class="space-y-4">
                        @php $hasComments = false; @endphp
                        @foreach($items ?? [] as $item)
                        @foreach($item->comments ?? [] as $comment)
                        @php $hasComments = true; @endphp
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 shadow-sm relative">
                            <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="sm:absolute sm:top-4 sm:right-4 mb-3 sm:mb-0" onsubmit="return confirm('Remove this inquiry permanently?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 text-red-600 px-3 py-1.5 rounded-full hover:bg-red-200 border border-red-300 font-black text-xs uppercase">
                                    Delete Inquiry
                                </button>
                            </form>

                            <div class="mb-2 flex items-center gap-2 flex-wrap">
                                <p class="text-[10px] font-black text-blue-500 uppercase">Item: {{ $item->name }}</p>
                                @if($comment->admin_reply)
                                <span class="px-2 py-0.5 rounded text-[9px] font-black bg-green-100 text-green-700 uppercase">Replied</span>
                                @else
                                <span class="px-2 py-0.5 rounded text-[9px] font-black bg-amber-100 text-amber-700 uppercase">Needs Reply</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold mb-1">{{ $comment->customer_name }} asks:</p>
                            <p class="text-sm text-gray-700 mb-4 italic">"{{ $comment->comment }}"</p>

                            <form action="{{ route('comment.reply', $comment->id) }}" method="POST">
                                @csrf
                                <textarea name="admin_reply" class="w-full border p-2 rounded-lg text-sm mb-2" placeholder="Write response here...">{{ $comment->admin_reply }}</textarea>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase border-2 border-blue-800 shadow-sm hover:bg-blue-700">
                                    Submit Reply
                                </button>
                            </form>
                        </div>
                        @endforeach
                        @endforeach

                        @unless($hasComments)
                        <p class="text-sm text-gray-500">No customer inquiries yet.</p>
                        @endunless
                    </div>
                </div>

            </div>
        </div>

        <script>
            // Formatted price input
            const disp = document.getElementById('price_display');
            const real = document.getElementById('real_price');
            if (disp && real) {
                disp.addEventListener('input', function(e) {
                    let val = e.target.value.replace(/\D/g, "");
                    real.value = val;
                    e.target.value = val ? new Intl.NumberFormat('en-KE').format(val) : "";
                });
            }

            // Live image preview on Add Furniture form
            const imgInput = document.getElementById('newItemImage');
            const imgPreview = document.getElementById('newItemPreview');
            const imgHint = document.getElementById('newItemHint');
            if (imgInput && imgPreview) {
                imgInput.addEventListener('change', function(e) {
                    const file = e.target.files?.[0];
                    if (file) {
                        imgPreview.src = URL.createObjectURL(file);
                        imgPreview.classList.remove('hidden');
                        if (imgHint) imgHint.textContent = file.name;
                    } else {
                        imgPreview.classList.add('hidden');
                        if (imgHint) imgHint.textContent = 'Optional: upload a clear product photo (JPG, PNG, WEBP).';
                    }
                });
            }

            // Inventory search + stock status filter
            const searchInput = document.getElementById('inventorySearch');
            const stockFilter = document.getElementById('stockFilter');

            function filterInventory() {
                const f = (searchInput?.value || '').toLowerCase();
                const mode = stockFilter?.value || 'all';
                const rows = document.querySelectorAll('.inventory-row');
                rows.forEach(r => {
                    const name = r.querySelector('.search-name').innerText.toLowerCase();
                    const cat = r.querySelector('.search-category').innerText.toLowerCase();
                    const stock = parseInt(r.dataset.stock || '0', 10);
                    const matchesText = name.includes(f) || cat.includes(f);
                    const matchesStock =
                        mode === 'all' ||
                        (mode === 'low' && stock <= 2) ||
                        (mode === 'out' && stock <= 0);
                    r.style.display = (matchesText && matchesStock) ? '' : 'none';
                });
            }

            searchInput?.addEventListener('keyup', filterInventory);
            stockFilter?.addEventListener('change', filterInventory);
        </script>
</x-app-layout>