<x-default-layout title="Categories" section_title="Category detail">
    <div class="grid grid-cols-3">
        <div
            class="flex flex-col gap-4 px-6 py-4 bg-white border border-t-4 border-zinc-300 shadow col-span-3 md:col-span-2">
            <div class="flex flex-col gap-2">
                <div>Name</div>
                <div class="px-3 py-2 border border-zinc-300">{{ $category->name }}</div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('categories.index') }}"
                    class="border border-slate-500 text-slate-500 px-3 py-2 cursor-pointer">
                    <span>Back</span>
                </a>
                <a href="{{ route('categories.edit', $category->id) }}"
                    class="bg-yellow-500 border border-yellow-500 text-white px-3 py-2 cursor-pointer">
                    <span>Edit</span>
                </a>
            </div>
        </div>
    </div>
</x-default-layout>