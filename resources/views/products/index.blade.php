<x-templates.layout>
    <x-slot:title>Inventario | Riwi Shop</x-slot>

    <div class="space-y-8">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Inventario</h2>
                <p class="text-slate-400">Gestionando productos desde Eloquent ORM</p>
            </div>
            <a href="{{ route('products.create') }}">
                <x-atoms.button color="blue" size="md">+ Nuevo Producto</x-atoms.button>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/50 text-emerald-400 p-4 rounded-2xl flex items-center gap-3 animate-fade-in">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl overflow-hidden backdrop-blur-sm shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-widest border-b border-slate-700">
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Producto</th>
                            <th class="px-6 py-4 font-semibold">Categoría</th>
                            <th class="px-6 py-4 text-right font-semibold">Precio</th>
                            <th class="px-6 py-4 text-center font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-700/30 transition-all group">
                                <td class="px-6 py-4 text-slate-500 font-mono text-sm">#{{ $product->id }}</td>
                                <td class="px-6 py-4 font-bold text-white group-hover:text-blue-400 transition-colors">
                                    {{ $product->name }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-slate-900/50 px-3 py-1 rounded-full text-xs text-slate-400 border border-slate-700">
                                        {{ $product->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-400">
                                    ${{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="text-blue-500 hover:text-blue-400 font-medium text-sm transition-colors">Ver</a>
                                        <a href="{{ route('products.edit', $product->id) }}"
                                            class="text-slate-500 hover:text-white font-medium text-sm transition-colors">Editar</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-slate-900 p-6 rounded-full mb-4 border border-slate-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-14L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-slate-300">No hay productos registrados</h3>
                                        <p class="text-slate-500 max-w-xs mx-auto mt-2">
                                            Comienza agregando un nuevo artículo a tu catálogo digital.
                                        </p>
                                        <div class="mt-8">
                                            <a href="{{ route('products.create') }}">
                                                <x-atoms.button color="blue" size="sm" class="!rounded-full px-10">
                                                    + Crear Producto
                                                </x-atoms.button>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-templates.layout>
