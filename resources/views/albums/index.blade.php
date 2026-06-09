<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mis Álbumes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <section class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Crear Nuevo Álbum</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Organiza tus recursos fotográficos creando un contenedor estructurado.</p>
                    </header>

                    <form method="post" action="{{ route('albums.store') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="title" value="Título del Álbum" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <div>
                            <x-input-label for="description" value="Descripción (Opcional)" />
                            <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"></textarea>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Guardar Álbum</x-primary-button>
                        </div>
                    </form>
                </section>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Módulos de Álbumes Disponibles</h3>
                
                @if($albums->isEmpty())
                    <p class="text-sm text-gray-600 dark:text-gray-400">No se registran álbumes en la cuenta actual.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($albums as $album)
                            <div class="border dark:border-gray-700 rounded-lg p-4 flex flex-col justify-between bg-gray-50 dark:bg-gray-900/50">
                                <div>
                                    <h4 class="font-bold text-xl text-indigo-600 dark:text-indigo-400">{{ $album->title }}</h4>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">{{ $album->description }}</p>
                                    <span class="inline-block mt-2 text-xs bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300 px-2 py-1 rounded">
                                        {{ $album->photos_count }} elementos guardados
                                    </span>
                                </div>
                                
                                <div class="mt-4 flex gap-2 justify-end">
                                    <a href="{{ route('albums.show', $album) }}" class="inline-flex items-center px-3 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white text-center">
                                        Explorar
                                    </a>
                                    
                                    <form method="post" action="{{ route('albums.destroy', $album) }}" onsubmit="return confirm('¿Confirmar la eliminación permanente de este elemento?')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>