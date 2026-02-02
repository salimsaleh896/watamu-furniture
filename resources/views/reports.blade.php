<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <h2 class="text-2xl font-bold text-gray-800">Business Insights</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Total Value in KSh --}}
                <div class="bg-green-50 p-6 rounded-lg shadow border-l-4 border-green-500">
                    <h3 class="font-bold text-green-800">Total Inventory Value</h3>
                    <p class="text-3xl font-bold">KSh {{ number_format($totalValue, 0) }}</p>
                </div>

                {{-- Categories --}}
                <div class="bg-blue-50 p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <h3 class="font-bold text-blue-800">Categories Tracked</h3>
                    <p class="text-3xl font-bold">{{ count($categorySummary) }} Groups</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>