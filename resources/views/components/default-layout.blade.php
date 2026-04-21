@props(['title', 'section_title' => 'Menu'])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }}</title>
</head>

<body class="bg-zinc-100">
    <main>
        <header class="flex items-center justify-between bg-white border-b border-zinc-300 sticky top-0 px-8 py-4">
            <h2 class="text-xl font-bold">Sistem Produk & Kategori</h2>
            <nav>
                <ul class="flex gap-4">
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="{{ request()->is('dashboard') ? 'text-black' : 'text-zinc-500' }} font-semibold text-sm">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}"
                            class="{{ request()->is('categories*') ? 'text-black' : 'text-zinc-500' }} font-semibold text-sm">
                            Categories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}"
                            class="{{ request()->is('products*') ? 'text-black' : 'text-zinc-500' }} font-semibold text-sm">
                            Products
                        </a>
                    </li>
                </ul>
            </nav>
        </header>

        <section class="px-8 py-4 flex flex-col gap-6">
            <h1 class="text-3xl font-bold">{{ $section_title }}</h1>
            {{ $slot }}
        </section>
    </main>
</body>

</html>