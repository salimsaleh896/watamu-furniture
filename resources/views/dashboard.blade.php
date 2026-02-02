<script src="https://cdn.tailwindcss.com"></script>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <img src="{{ asset('log/logo2.png') }}" alt="Logo" style="height: 50px; width: 100px; object-fit: cover;" class="rounded shadow-sm">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Watamu Rattan Furniture Admin Panel') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
            <div class="p-4 bg-green-600 text-white font-bold rounded-lg shadow-lg">
                ✅ {{ session('success') }}
            </div>
            @endif

            <div id="inventory" class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
                <h3 class="font-black text-lg mb-6 text-teal-700 uppercase">Add New Furniture Piece</h3>
                <form action="{{ route('furniture.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <input type="text" name="name" placeholder="Name" required class="border p-2 rounded-lg">
                        <select name="category" class="border p-2 rounded-lg">
                            <option value="Outdoor Set">Outdoor Set</option>
                            <option value="Sunbed">Sunbed</option>
                            <option value="Dining">Dining</option>
                        </select>
                        <div class="relative">
                            <input type="text" id="price_display" placeholder="Price (KSH)" required class="border p-2 rounded-lg w-full">
                            <input type="hidden" name="price" id="real_price">
                        </div>
                        <input type="number" name="stock" placeholder="Stock" required class="border p-2 rounded-lg">
                    </div>
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg mb-4">
                        <input type="file" name="image" class="text-xs">
                    </div>
                    <button type="submit" class="w-full bg-teal-600 text-white py-4 rounded-xl font-black uppercase border-2 border-teal-800 hover:bg-teal-700 transition-all">
                        ➕ Save to Inventory
                    </button>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-black text-gray-800 uppercase">Current Stock</h3>
                    <input type="text" id="inventorySearch" placeholder="🔍 Search items..." class="border p-2 rounded-lg text-sm w-64">
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="inventoryTable">
                        <tr class="bg-gray-100 text-[10px] font-black uppercase">
                            <th class="p-3 border">Preview</th>
                            <th class="p-3 border">Item Name</th>
                            <th class="p-3 border">Category</th>
                            <th class="p-3 border">Price</th>
                            <th class="p-3 border">Stock</th>
                            <th class="p-3 border">Actions</th>
                        </tr>
                        @foreach($items as $item)
                        <tr class="inventory-row border-b hover:bg-gray-50">
                            <td class="p-3 border">
                                @if($item->image)
                                <img src="{{ asset('uploads/images/' . $item->image) }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded shadow-sm">
                                @endif
                            </td>
                            <td class="p-3 border font-bold search-name text-sm">{{ $item->name }}</td>
                            <td class="p-3 border text-xs text-teal-600 font-bold uppercase search-category">{{ $item->category }}</td>
                            <td class="p-3 border text-sm">KSH {{ number_format($item->price) }}</td>
                            <td class="p-3 border">
                                <span class="px-2 py-1 rounded text-[10px] font-black {{ $item->stock < 5 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                                    {{ $item->stock }} IN STOCK
                                </span>
                            </td>
                            <td class="p-3 border">
                                <div class="flex gap-2">
                                    <a href="{{ route('furniture.edit', $item->id) }}" class="text-blue-600 font-bold text-xs uppercase underline">Edit</a>
                                    <form action="{{ route('furniture.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete item?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 font-bold text-xs uppercase underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
                <h3 class="font-black text-indigo-700 uppercase mb-6">Post Workshop Update</h3>
                <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="text" name="title" placeholder="News Title" required class="w-full border p-2 rounded-lg">
                    <textarea name="content" rows="2" placeholder="Describe the news..." required class="w-full border p-2 rounded-lg"></textarea>
                    <div class="flex items-center gap-4">
                        <input type="file" name="image" class="text-xs">
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-black uppercase border-2 border-indigo-900 shadow-md">
                            📢 Post Update
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
                <h3 class="font-black text-orange-600 uppercase mb-6">Pending Reviews Approval</h3>
                <div class="space-y-4">
                    @foreach($testimonials as $t)
                    <div class="p-4 border rounded-lg flex justify-between items-center {{ !$t->is_approved ? 'bg-orange-50 border-orange-200' : 'bg-gray-50' }}">
                        <div>
                            <p class="text-sm font-bold">{{ $t->name }} <span class="text-orange-500">({{ $t->rating }}★)</span></p>
                            <p class="text-xs italic text-gray-600">"{{ $t->message }}"</p>
                            @if(!$t->is_approved)
                            <span class="text-[10px] font-black text-orange-600 uppercase">Status: Awaiting Approval</span>
                            @endif
                        </div>
                        <div class="flex gap-4">
                            @if(!$t->is_approved)
                            <form action="{{ route('admin.testimonials.approve', $t->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="bg-green-600 text-white px-4 py-2 rounded font-black text-[10px] uppercase border-2 border-green-800">Approve</button>
                            </form>
                            @endif
                            <form action="{{ route('admin.testimonials.delete', $t->id) }}" method="POST" onsubmit="return confirm('Delete review?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-4 py-2 rounded font-black text-[10px] uppercase border-2 border-red-800">Delete</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">
                <h3 class="font-black text-blue-700 uppercase mb-6">Inquiries & Comments</h3>
                <div class="space-y-4">
                    @foreach($items as $item)
                    @foreach($item->comments as $comment)
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 shadow-sm relative">
                        <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="absolute top-4 right-4" onsubmit="return confirm('Remove this inquiry permanently?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-100 text-red-600 p-2 rounded-full hover:bg-red-200 border border-red-300">
                                <span class="font-black text-xs uppercase">Delete Inquiry</span>
                            </button>
                        </form>

                        <div class="mb-2">
                            <p class="text-[10px] font-black text-blue-500 uppercase">Item: {{ $item->name }}</p>
                            <p class="text-xs font-bold">{{ $comment->customer_name }} asks:</p>
                        </div>
                        <p class="text-sm text-gray-700 mb-4 italic">"{{ $comment->comment }}"</p>

                        <form action="{{ route('comment.reply', $comment->id) }}" method="POST">
                            @csrf
                            <textarea name="admin_reply" class="w-full border p-2 rounded-lg text-sm mb-2" placeholder="Write response here...">{{ $comment->admin_reply }}</textarea>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase border-2 border-blue-800 shadow-sm">Submit Reply</button>
                        </form>
                    </div>
                    @endforeach
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <script>
        const disp = document.getElementById('price_display');
        const real = document.getElementById('real_price');
        disp.addEventListener('input', function(e) {
            let val = e.target.value.replace(/\D/g, "");
            real.value = val;
            e.target.value = val ? new Intl.NumberFormat('en-KE').format(val) : "";
        });

        document.getElementById('inventorySearch').addEventListener('keyup', function() {
            let f = this.value.toLowerCase();
            let rows = document.querySelectorAll('.inventory-row');
            rows.forEach(r => {
                let name = r.querySelector('.search-name').innerText.toLowerCase();
                let cat = r.querySelector('.search-category').innerText.toLowerCase();
                r.style.display = (name.includes(f) || cat.includes(f)) ? "" : "none";
            });
        });
    </script>
</x-app-layout>