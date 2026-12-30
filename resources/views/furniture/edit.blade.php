<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Furniture Piece') }}: <span class="text-teal-600">{{ $item->name }}</span>
            </h2>
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-500 hover:text-teal-700 uppercase">
                ← Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8 border border-gray-200">

                @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                    <p class="font-black uppercase mb-1">Please fix the following errors:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('furniture.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">

                        <div class="flex flex-col items-center justify-center p-5 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Image Preview</label>
                            <div class="w-48 h-48 relative overflow-hidden rounded-lg shadow-md border bg-white">
                                <img id="main-preview"
                                    src="{{ $item->image ? asset('uploads/images/' . $item->image) : asset('logob/logo2.png') }}"
                                    alt="{{ $item->name }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <p class="text-[10px] text-gray-400 mt-2 uppercase">Currently saved image shown above</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Item Name</label>
                            <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Price (KSH)</label>
                                <input type="number" id="editPrice" name="price" min="0" value="{{ old('price', $item->price) }}" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                                <p id="editPricePreview" class="text-[11px] text-teal-700 font-semibold mt-1">
                                    KSH {{ number_format((int) old('price', $item->price)) }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Stock Level</label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="adjustStock(-1)" class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 hover:bg-gray-100 font-black text-sm">−</button>
                                    <input type="number" id="editStock" name="stock" min="0" value="{{ old('stock', $item->stock) }}" required
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 text-center font-bold">
                                    <button type="button" onclick="adjustStock(1)" class="px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 hover:bg-gray-100 font-black text-sm">+</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Category</label>
                                @php $currentCat = old('category', $item->category); @endphp
                                <select name="category" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500">
                                    @foreach(['Outdoor Set', 'Sunbed', 'Dining', 'Sofa', 'Chairs'] as $cat)
                                    <option value="{{ $cat }}" {{ $currentCat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="p-4 bg-teal-50 rounded-xl border border-teal-100">
                            <h4 class="text-xs font-bold text-teal-700 uppercase mb-4">Update Media (Leave blank to keep current)</h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">New Image</label>
                                    <input type="file" id="image-input" name="image" accept="image/*" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-teal-100 file:text-teal-800 hover:file:bg-teal-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">New Video (Optional)</label>
                                    <input type="file" name="video" accept="video/*" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-teal-100 file:text-teal-800 hover:file:bg-teal-200">
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 flex flex-col sm:flex-row gap-3">
                            <button type="submit" class="flex-1 bg-teal-700 hover:bg-teal-800 text-white font-black py-4 rounded-xl shadow-lg transition transform active:scale-95 uppercase tracking-widest">
                                Save Updated Piece
                            </button>
                            <a href="{{ route('dashboard') }}" class="px-6 py-4 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs uppercase tracking-wider flex items-center justify-center hover:bg-gray-50 transition">
                                Cancel
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const imgInput = document.getElementById('image-input');
        const mainPreview = document.getElementById('main-preview');
        if (imgInput && mainPreview) {
            imgInput.addEventListener('change', evt => {
                const [file] = evt.target.files || [];
                if (file) {
                    mainPreview.src = URL.createObjectURL(file);
                }
            });
        }

        const priceInput = document.getElementById('editPrice');
        const pricePreview = document.getElementById('editPricePreview');
        if (priceInput && pricePreview) {
            priceInput.addEventListener('input', () => {
                const val = Math.max(0, parseInt(priceInput.value || '0', 10));
                pricePreview.textContent = 'KSH ' + val.toLocaleString();
            });
        }

        function adjustStock(delta) {
            const stockInput = document.getElementById('editStock');
            if (!stockInput) return;
            const next = Math.max(0, parseInt(stockInput.value || '0', 10) + delta);
            stockInput.value = next;
        }
    </script>
</x-app-layout>