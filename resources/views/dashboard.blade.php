<x-default-layout title="Dashboard" section_title="Dashboard">
    <div class="grid grid-cols-2 gap-4">
        <div class="px-6 py-4 bg-blue-50 border border-blue-400 shadow">
            <div class="text-zinc-600 text-sm">Total Categories</div>
            <div class="text-2xl font-bold">{{ $totalCategories }}</div>
        </div>
        <div class="px-6 py-4 bg-green-50 border border-green-400 shadow">
            <div class="text-zinc-600 text-sm">Total Products</div>
            <div class="text-2xl font-bold">{{ $totalProducts }}</div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <h2 class="text-xl font-bold mb-2">Latest Categories</h2>
            <table class="min-w-full bg-white shadow">
                <thead>
                    <tr class="border-b border-zinc-200 text-sm">
                        <th class="py-3 px-6 text-left">#</th>
                        <th class="py-3 px-6 text-left">Name</th>
                    </tr>
                </thead>
                <tbody class="text-zinc-700 text-sm">
                    @forelse ($categories as $category)
                        <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                            <td class="py-3 px-6">{{ $loop->iteration }}</td>
                            <td class="py-3 px-6">{{ $category->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-4 text-zinc-500">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            <h2 class="text-xl font-bold mb-2">Latest Products</h2>
            <table class="min-w-full bg-white shadow">
                <thead>
                    <tr class="border-b border-zinc-200 text-sm">
                        <th class="py-3 px-6 text-left">#</th>
                        <th class="py-3 px-6 text-left">Name</th>
                        <th class="py-3 px-6 text-left">Category</th>
                    </tr>
                </thead>
                <tbody class="text-zinc-700 text-sm">
                    @forelse ($products as $product)
                        <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                            <td class="py-3 px-6">{{ $loop->iteration }}</td>
                            <td class="py-3 px-6">{{ $product->name }}</td>
                            <td class="py-3 px-6">{{ $product->category->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-zinc-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-default-layout>