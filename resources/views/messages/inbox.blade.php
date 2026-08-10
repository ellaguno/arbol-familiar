<x-app-layout>
    <x-slot name="title">{{ __('Bandeja de entrada') }} - {{ config('app.name') }}</x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-theme">{{ __('Mensajes') }}</h1>
                <p class="text-theme-secondary mt-1">
                    @if($unreadCount > 0)
                        {{ __(':count sin leer', ['count' => $unreadCount]) }}
                    @else
                        {{ __('Todos leidos') }}
                    @endif
                </p>
            </div>
            <a href="{{ route('messages.compose') }}" class="btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                {{ __('Nuevo mensaje') }}
            </a>
        </div>

        <!-- Tabs -->
        <div class="border-b border-theme mb-6">
            <nav class="-mb-px flex space-x-4 sm:space-x-8 overflow-x-auto whitespace-nowrap">
                <a href="{{ route('messages.inbox') }}"
                   class="border-b-2 border-mf-primary text-mf-primary py-4 px-1 text-sm font-medium">
                    {{ __('Recibidos') }}
                    @if($unreadCount > 0)
                        <span class="ml-2 bg-mf-primary text-white text-xs px-2 py-0.5 rounded-full">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('messages.sent') }}"
                   class="border-b-2 border-transparent text-theme-muted hover:text-theme-secondary hover:border-theme py-4 px-1 text-sm font-medium">
                    {{ __('Enviados') }}
                </a>
            </nav>
        </div>

        <!-- Filtros -->
        <div class="card mb-6">
            <div class="card-body">
                <form action="{{ route('messages.inbox') }}" method="GET" class="flex flex-wrap gap-4 items-center">
                    <div>
                        <select name="type" class="form-input text-sm">
                            <option value="">{{ __('Todos los tipos') }}</option>
                            <option value="general" {{ request('type') === 'general' ? 'selected' : '' }}>{{ __('Mensajes') }}</option>
                            <option value="broadcast" {{ request('type') === 'broadcast' ? 'selected' : '' }}>{{ __('Difusion') }}</option>
                            <option value="system" {{ request('type') === 'system' ? 'selected' : '' }}>{{ __('Sistema') }}</option>
                            <option value="invitation" {{ request('type') === 'invitation' ? 'selected' : '' }}>{{ __('Invitaciones') }}</option>
                            <option value="consent_request" {{ request('type') === 'consent_request' ? 'selected' : '' }}>{{ __('Consentimientos') }}</option>
                            <option value="chat_request" {{ request('type') === 'chat_request' ? 'selected' : '' }}>{{ __('Solicitudes de chat') }}</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="unread" value="1" class="form-checkbox"
                               {{ request('unread') ? 'checked' : '' }}>
                        <span class="text-sm">{{ __('Solo no leidos') }}</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="action_required" value="1" class="form-checkbox"
                               {{ request('action_required') ? 'checked' : '' }}>
                        <span class="text-sm">{{ __('Requieren accion') }}</span>
                    </label>

                    <button type="submit" class="btn-outline text-sm">{{ __('Filtrar') }}</button>
                    <a href="{{ route('messages.inbox') }}" class="text-sm text-theme-muted hover:text-theme-secondary">{{ __('Limpiar') }}</a>
                </form>
            </div>
        </div>

        @if($actionCount > 0)
            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span class="text-yellow-800 dark:text-yellow-200">
                    {{ __('Tienes :count solicitudes pendientes que requieren tu atencion.', ['count' => $actionCount]) }}
                </span>
            </div>
        @endif

        @if($messages->isEmpty())
            <div class="card">
                <div class="card-body text-center py-12">
                    <svg class="w-16 h-16 text-theme-muted mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="text-lg font-medium text-theme mb-2">{{ __('Bandeja vacia') }}</h3>
                    <p class="text-theme-muted">{{ __('No tienes mensajes en tu bandeja de entrada.') }}</p>
                </div>
            </div>
        @else
            <div class="flex justify-end mb-4">
                <form action="{{ route('messages.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-mf-primary hover:underline">
                        {{ __('Marcar todos como leidos') }}
                    </button>
                </form>
            </div>

            <div class="card divide-y divide-theme">
                @foreach($messages as $message)
                    @php $isRead = $message->isReadByCurrentUser(); @endphp
                    <a href="{{ route('messages.show', $message) }}"
                       class="block p-4 hover:bg-theme-secondary transition-colors {{ !$isRead ? 'bg-blue-50 dark:bg-blue-900/30' : '' }}">
                        <div class="flex items-start gap-4">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                @if($message->isBroadcast())
                                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                        </svg>
                                    </div>
                                @elseif($message->isSystemMessage())
                                    <div class="w-10 h-10 rounded-full bg-theme-secondary flex items-center justify-center">
                                        <svg class="w-5 h-5 text-theme-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @elseif($message->sender && $message->sender->photo)
                                    <img src="{{ Storage::url($message->sender->photo) }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-mf-primary text-white flex items-center justify-center font-medium">
                                        {{ $message->sender ? substr($message->sender->name, 0, 1) : '?' }}
                                    </div>
                                @endif
                            </div>

                            <!-- Contenido -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    @if(!$isRead)
                                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    @endif
                                    <span class="font-medium text-theme {{ !$isRead ? 'font-semibold' : '' }}">
                                        {{ $message->sender ? $message->sender->name : __('Sistema') }}
                                    </span>

                                    @if($message->isBroadcast())
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300">
                                            {{ $message->getBroadcastScopeLabel() }}
                                        </span>
                                    @elseif($message->type === 'invitation')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300">
                                            {{ __('Invitacion') }}
                                        </span>
                                    @elseif($message->type === 'consent_request')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300">
                                            {{ __('Consentimiento') }}
                                        </span>
                                    @elseif($message->type === 'chat_request')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300">
                                            {{ __('Solicitud de chat') }}
                                        </span>
                                    @elseif($message->type === 'system')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                            {{ __('Sistema') }}
                                        </span>
                                    @endif

                                    @if($message->action_required && $message->action_status === 'pending')
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300">
                                            {{ __('Accion requerida') }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-theme truncate {{ !$isRead ? 'font-semibold' : '' }}">
                                    {{ $message->subject }}
                                </h3>

                                <p class="text-sm text-theme-muted truncate mt-1">
                                    {{ Str::limit(strip_tags($message->body), 100) }}
                                </p>

                                @if($message->relatedPerson)
                                    <p class="text-xs text-theme-muted mt-1">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $message->relatedPerson->full_name }}
                                    </p>
                                @endif
                            </div>

                            <!-- Fecha -->
                            <div class="flex-shrink-0 text-right">
                                <span class="text-sm text-theme-muted">
                                    {{ $message->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
