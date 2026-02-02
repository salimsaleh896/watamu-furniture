<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Furniture Piece') }}: <span class="text-teal-600">{{ $item->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200">

                <div class="mb-6">
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-400 hover:text-teal-600 uppercase flex items-center gap-1 transition">
                        ← Back to Inventory
                    </a>
                </div>

                <form action="{{ route('furniture.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">

                        <div class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Image Preview</label>
                            <div style="width: 200px; height: 200px;" class="relative overflow-hidden rounded shadow-md border bg-white">
                                <img id="main-preview"
                                    src="{{ $item->image ? asset('uploads/images/' . $item->image) : 'https://via.placeholder.com/200' }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <p class="text-[10px] text-gray-400 mt-2 uppercase">Currently saved image shown above</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Item Name</label>
                            <input type="text" name="name" value="{{ $item->name }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Price (KSH)</label>
                                <input type="number" name="price" value="{{ $item->price }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Stock Level</label>
                                <input type="number" name="stock" value="{{ $item->stock }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Category</label>
                            <select name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                                <option value="Outdoor Set" {{ $item->category == 'Outdoor Set' ? 'selected' : '' }}>Outdoor Set</option>
                                <option value="Sunbed" {{ $item->category == 'Sunbed' ? 'selected' : '' }}>Sunbed</option>
                                <option value="Dining" {{ $item->category == 'Dining' ? 'selected' : '' }}>Dining</option>
                            </select>
                        </div>

                        <div class="p-4 bg-teal-50 rounded-lg border border-teal-100">
                            <h4 class="text-xs font-bold text-teal-700 uppercase mb-4">Update Media (Leave blank to keep current)</h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">New Image</label>
                                    <input type="file" id="image-input" name="image" accept="image/*" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">New Video</label>
                                    <input type="file" name="video" accept="video/*" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-black py-4 rounded-lg shadow-lg transition transform active:scale-95 uppercase tracking-widest">
                                Save Updated Piece
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('image-input').onchange = evt => {
            const [file] = document.getElementById('image-input').files;
            if (file) {
                document.getElementById('main-preview').src = URL.createObjectURL(file);
            }
        }
    </script>
</x-app-layout>