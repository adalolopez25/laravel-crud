<x-templates.layout>
    <x-slot:title>Nuevo Producto | Riwi Shop</x-slot>

    <div class="min-h-screen bg-slate-900 p-4 md:p-8 flex justify-center items-center">

        <div class="w-full max-w-2xl bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl p-8 animate-fade-in">

            <div class="mb-8 border-b border-slate-700 pb-6">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 bg-blue-500/10 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-white">Registrar Producto</h2>
                </div>
                <p class="text-slate-400">Completa la información para añadir un nuevo artículo al inventario.</p>
            </div>

            <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Nombre del Producto</label>
                        <x-atoms.input name="name" value="{{ old('name') }}" placeholder="Ej: Teclado Mecánico RGB"
                            class="{{ $errors->has('name') ? 'border-red-500 shadow-[0_0_10px_rgba(239,68,68,0.2)]' : '' }}" />
                        @error('name')
                            <p class="text-xs text-red-400 mt-1 ml-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Categoría</label>
                        <select name="category"
                            class="w-full bg-slate-900 border-2 {{ $errors->has('category') ? 'border-red-500' : 'border-slate-700' }} p-2.5 rounded-lg text-slate-300 focus:border-blue-500 outline-none transition cursor-pointer">
                            <option value="">Seleccionar...</option>
                            <option value="Periféricos" {{ old('category') == 'Periféricos' ? 'selected' : '' }}>
                                Periféricos</option>
                            <option value="Hardware" {{ old('category') == 'Hardware' ? 'selected' : '' }}>Hardware
                            </option>
                            <option value="Software" {{ old('category') == 'Software' ? 'selected' : '' }}>Software
                            </option>
                        </select>
                        @error('category')
                            <p class="text-xs text-red-400 mt-1 ml-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Precio (USD)</label>
                        <x-atoms.input name="price" type="number" step="0.01" value="{{ old('price') }}"
                            class="{{ $errors->has('price') ? 'border-red-500' : '' }}" />
                        @error('price')
                            <p class="text-xs text-red-400 mt-1 ml-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Stock Inicial</label>
                        <x-atoms.input name="stock_quantity" type="number" value="{{ old('stock_quantity') }}"
                            class="{{ $errors->has('stock_quantity') ? 'border-red-500' : '' }}" />
                        @error('stock_quantity')
                            <p class="text-xs text-red-400 mt-1 ml-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-300 ml-1">Descripción Detallada</label>
                    <textarea name="description" rows="4"
                        class="w-full bg-slate-900 border-2 {{ $errors->has('description') ? 'border-red-500' : 'border-slate-700' }} p-3 rounded-lg text-white placeholder:text-slate-600 focus:border-blue-500 outline-none transition">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs text-red-400 mt-1 ml-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700">
                    <a href="{{ route('products.index') }}"
                        class="text-slate-400 hover:text-white transition-colors text-sm font-medium">Cancelar</a>
                    <x-atoms.button type="submit" color="blue" size="lg">Guardar Producto</x-atoms.button>
                </div>
            </form>
        </div>
    </div>
    </x-layout>
