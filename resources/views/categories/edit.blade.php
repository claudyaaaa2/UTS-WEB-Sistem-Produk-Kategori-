<x-default-layout title="Categories" section_title="Edit category data">
    <div class="grid grid-cols-3">
        <form action="{{ route('categories.store') }}" method="POST"
            class="flex flex-col gap-4 px-6 py-4 bg-white border border-zinc-300 shadow col-span-3 md:col-span-2">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4"
                <div class="flex flex-col gap-2">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name"
                        class="px-3 py-2 border border-zinc-300 bg-slate-50"
                        placeholder="Category Name" value="{{ old('name') }}">
                @error('name')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="self-end flex gap-2">
                <a href="{{ route('categories.index') }}"
                    class="border border-slate-500 text-slate-500 px-3 py-2 cursor-pointer">
                    <span>Cancel</span>
                </a>
                <button type="submit"
                    class="bg-blue-50 border border-blue-400 text-blue-400 px-3 py-2 flex items-center gap-2 cursor-pointer">
                    <span>Update</span>
                </button>
            </div>
        </form>
    </div>
</x-default-layout>