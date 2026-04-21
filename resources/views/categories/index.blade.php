<x-default-layout title="Categories" section_title="Categories">
    @if (session('success'))
        <div class="bg-green-50 border border-green-500 text-green-500 px-3 py-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex">
        <a href="{{ route('categories.create') }}"
            class="bg-green-50 text-green-500 border border-green-500 px-3 py-2 flex items-center gap-2">
            + Add Category
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow">
            <thead>
                <tr class="border-b border-zinc-200 text-sm">
                    <th class="py-3 px-6 text-left">#</th>
                    <th class="py-3 px-6 text-left">Name</th>
                    <th class="py-3 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-zinc-700 text-sm">
                @forelse ($categories as $category)
                    <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                        <td class="py-3 px-6">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6">{{ $category->name }}</td>
                        <td class="py-3 px-6 flex justify-center gap-1">
                            <a href="{{ route('categories.show', $category->id) }}"
                                class="bg-blue-50 border border-blue-500 px-2 py-1 text-blue-500 text-sm">Detail
                            </a>
                            <a href="{{ route('categories.edit', $category->id) }}"
                                class="bg-yellow-50 border border-yellow-500 px-2 py-1 text-yellow-500 text-sm">Edit
                            </a>
                            <form onsubmit="return confirm('Are you sure?')" method="POST"
                                action="{{ route('categories.destroy', $category->id) }}">
                                @method('DELETE')
                                @csrf
                                <button type="submit"
                                    class="bg-red-50 border border-red-500 px-2 py-1 text-red-500 text-sm">Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-zinc-500">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-default-layout>