<x-app-layout>
    <x-slot name="title">{{ __('Restaurar imagenes') }} - {{ __('Administracion') }}</x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-theme">{{ __('Restaurar imagenes') }}</h1>
                <p class="text-theme-secondary mt-1">{{ __('Repone archivos de fotos/documentos perdidos usando sus nombres originales') }}</p>
            </div>
            <a href="{{ route('admin.tools') }}" class="btn-outline">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('Volver') }}
            </a>
        </div>

        @if(session('restore_not_found'))
            <div class="card mb-6">
                <div class="card-body">
                    <h3 class="font-semibold text-theme mb-2">{{ __('Sin coincidencia (primeros 50)') }}</h3>
                    <p class="text-sm text-theme-muted mb-2">{{ __('Estos nombres no se encontraron en la carpeta de restauracion:') }}</p>
                    <ul class="text-xs text-theme-muted list-disc pl-5 space-y-0.5 max-h-64 overflow-y-auto">
                        @foreach(session('restore_not_found') as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="card mb-6">
            <div class="card-body">
                <h3 class="font-semibold text-theme mb-3">{{ __('Como funciona') }}</h3>
                <ol class="text-sm text-theme-secondary list-decimal pl-5 space-y-2">
                    <li>{{ __('Con el Administrador de Archivos de cPanel, crea la carpeta') }} <code class="text-xs bg-theme-secondary px-1 rounded">{{ $sourceDirLabel }}</code> {{ __('(dentro del directorio de la aplicacion, junto a storage/app/public).') }}</li>
                    <li>{{ __('Sube ahi tu respaldo (el ZIP del GEDCOM con imagenes) y extraelo. Pueden quedar subcarpetas: se buscan archivos en todos los niveles.') }}</li>
                    <li>{{ __('Pulsa "Restaurar". Cada archivo cuyo nombre original coincida con un registro de la base se copiara a su ubicacion correcta. No se sobrescribe ni se borra nada.') }}</li>
                    <li>{{ __('Al terminar, borra la carpeta de restauracion.') }}</li>
                </ol>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="card"><div class="card-body text-center">
                <div class="text-2xl font-bold text-theme">{{ $sourceCount }}</div>
                <div class="text-sm text-theme-muted">{{ __('Archivos en la carpeta') }}</div>
                @unless($sourceDirExists)
                    <div class="text-xs text-amber-600 mt-1">{{ __('La carpeta no existe aun') }}</div>
                @endunless
            </div></div>
            <div class="card"><div class="card-body text-center">
                <div class="text-2xl font-bold text-theme">{{ $missingCount }}</div>
                <div class="text-sm text-theme-muted">{{ __('Registros con archivo faltante') }}</div>
            </div></div>
            <div class="card"><div class="card-body text-center">
                <div class="text-2xl font-bold {{ $matchableCount > 0 ? 'text-green-600' : 'text-theme' }}">{{ $matchableCount }}</div>
                <div class="text-sm text-theme-muted">{{ __('Coincidencias listas para restaurar') }}</div>
            </div></div>
        </div>

        <form action="{{ route('admin.tools.restore-media.apply') }}" method="POST" class="mb-6">
            @csrf
            <button type="submit" class="btn-primary" {{ $matchableCount === 0 ? 'disabled' : '' }}>
                {{ __('Restaurar :count archivos', ['count' => $matchableCount]) }}
            </button>
        </form>

        @if($orphanPhotos->isNotEmpty())
            <div class="card">
                <div class="card-body">
                    <h3 class="font-semibold text-theme mb-2">{{ __('Fotos de perfil no recuperables automaticamente') }}</h3>
                    <p class="text-sm text-theme-muted mb-3">
                        {{ __('Estas fotos se subieron directamente (no vienen de un GEDCOM), asi que no hay nombre original para casarlas. Habra que volver a subirlas en cada perfil:') }}
                    </p>
                    <ul class="text-sm text-theme-secondary list-disc pl-5 space-y-1 max-h-64 overflow-y-auto">
                        @foreach($orphanPhotos as $p)
                            <li><a href="{{ route('persons.show', $p) }}" class="text-blue-600 hover:underline">{{ $p->full_name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
