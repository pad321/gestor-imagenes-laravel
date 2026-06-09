<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Álbum: {{ $album->title }}
            </h2>
            <a href="{{ route('albums.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Volver</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <p class="text-gray-700 dark:text-gray-300 mb-6 font-medium text-lg border-b pb-4 dark:border-gray-700">
                    {{ $album->description ?? 'Sin descripción registrada.' }}
                </p>

                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Galería de Imágenes Asociadas</h3>

                @if($album->photos->isEmpty())
                    <p class="text-sm text-yellow-800 dark:text-yellow-400 bg-yellow-50 dark:bg-gray-900/80 p-4 rounded border border-yellow-200 dark:border-yellow-900">
                        No se registran imágenes enlazadas a este álbum multimedia.
                    </p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        @foreach($album->photos as $photo)
                            <div class="border dark:border-gray-700 rounded-lg overflow-hidden shadow-sm bg-gray-50 dark:bg-gray-900">
                                <img src="{{ $photo->url }}" alt="{{ $photo->caption }}" class="w-full h-48 object-cover">
                                <div class="p-3">
                                    <p class="text-sm text-gray-800 dark:text-gray-200 font-semibold">{{ $photo->caption }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>