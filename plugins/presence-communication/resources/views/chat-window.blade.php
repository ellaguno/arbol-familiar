<x-app-layout>
    <x-slot name="title">{{ __('Chat') }} - {{ config('app.name') }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-red-600 mb-6">{{ __('Chat') }}</h1>

        <div class="grid lg:grid-cols-3 gap-6" x-data="chatApp()" x-init="init()">
            {{-- Lista de conversaciones --}}
            <div class="card">
                <div class="card-body">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-theme">{{ __('Conversaciones') }}</h2>
                        <button @click="showCreateGroup = true"
                                class="p-1.5 rounded-full hover:bg-theme-secondary/20 text-theme-secondary hover:text-mf-primary transition-colors"
                                title="{{ __('Crear grupo') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Familia en linea --}}
                    <div class="mb-4" x-show="familyUsers.length > 0">
                        <h3 class="text-xs font-semibold text-theme-muted uppercase tracking-wider mb-2 flex items-center gap-2">
                            <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                            {{ __('Familia') }}
                            <span class="text-xs font-normal" x-text="'(' + familyUsers.length + ')'"></span>
                        </h3>
                        <div class="space-y-1">
                            <template x-for="user in familyUsers" :key="'fam-' + user.id">
                                <button @click="selectUser(user.id, user.name, user.photo)"
                                        class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/20 transition-colors text-left"
                                        :class="{ 'bg-mf-primary/10': selectedUserId === user.id }">
                                    <div class="relative">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-8 h-8 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-8 h-8 rounded-full bg-mf-primary text-white flex items-center justify-center text-sm font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()">
                                            </div>
                                        </template>
                                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></div>
                                    </div>
                                    <span class="text-sm text-theme" x-text="user.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Comunidad en linea --}}
                    <div class="mb-4" x-show="communityUsers.length > 0">
                        <h3 class="text-xs font-semibold text-theme-muted uppercase tracking-wider mb-2 flex items-center gap-2">
                            <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                            {{ __('Comunidad') }}
                            <span class="text-xs font-normal" x-text="'(' + communityUsers.length + ')'"></span>
                        </h3>
                        <div class="space-y-1">
                            <template x-for="user in communityUsers" :key="'com-' + user.id">
                                <button @click="selectUser(user.id, user.name, user.photo)"
                                        class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/20 transition-colors text-left"
                                        :class="{ 'bg-mf-primary/10': selectedUserId === user.id }">
                                    <div class="relative">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-8 h-8 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-8 h-8 rounded-full bg-gray-400 dark:bg-gray-600 text-white flex items-center justify-center text-sm font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()">
                                            </div>
                                        </template>
                                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></div>
                                    </div>
                                    <span class="text-sm text-theme" x-text="user.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Publico --}}
                    <div class="mb-4" x-show="publicUsers.length > 0">
                        <h3 class="text-xs font-semibold text-theme-muted uppercase tracking-wider mb-2 flex items-center gap-2">
                            <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                            {{ __('Publico') }}
                            <span class="text-xs font-normal" x-text="'(' + publicUsers.length + ')'"></span>
                        </h3>
                        <div class="space-y-1">
                            <template x-for="user in publicUsers" :key="'pub-' + user.id">
                                <button @click="selectUser(user.id, user.name, user.photo)"
                                        class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/20 transition-colors text-left"
                                        :class="{ 'bg-mf-primary/10': selectedUserId === user.id }">
                                    <div class="relative">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-8 h-8 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-8 h-8 rounded-full bg-blue-400 dark:bg-blue-600 text-white flex items-center justify-center text-sm font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()">
                                            </div>
                                        </template>
                                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></div>
                                    </div>
                                    <span class="text-sm text-theme" x-text="user.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Conversaciones recientes (directas + grupos mezclados) --}}
                    <h3 class="text-sm font-medium text-theme-secondary mb-2">{{ __('Recientes') }}</h3>
                    <div x-show="loadingConversations" class="text-center py-4">
                        <svg class="animate-spin h-5 w-5 mx-auto text-theme-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <template x-for="conv in allConversations" :key="(conv.type || 'direct') + '-' + (conv.group_id || conv.user_id)">
                            <button @click="conv.type === 'group' ? selectGroup(conv.group_id, conv.name, conv.participants) : selectUser(conv.user_id, conv.name, conv.photo)"
                                    class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/20 transition-colors text-left"
                                    :class="{
                                        'bg-mf-primary/10': conv.type === 'group'
                                            ? (chatMode === 'group' && selectedGroupId === conv.group_id)
                                            : (chatMode === 'direct' && selectedUserId === conv.user_id)
                                    }">
                                {{-- Avatar de grupo --}}
                                <template x-if="conv.type === 'group'">
                                    <div class="w-8 h-8 rounded-full bg-purple-500 text-white flex items-center justify-center text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                </template>
                                {{-- Avatar individual --}}
                                <template x-if="conv.type !== 'group'">
                                    <div>
                                        <template x-if="conv.photo">
                                            <img :src="conv.photo" class="w-8 h-8 rounded-full object-cover">
                                        </template>
                                        <template x-if="!conv.photo">
                                            <div class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-sm font-bold"
                                                 x-text="conv.name.charAt(0).toUpperCase()">
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-theme" x-text="conv.name"></span>
                                        <span x-show="conv.unread_count > 0"
                                              class="badge badge-primary text-xs"
                                              x-text="conv.unread_count"></span>
                                    </div>
                                    <p class="text-xs text-theme-secondary truncate" x-show="conv.last_message"
                                       x-text="conv.last_message
                                           ? (conv.type === 'group'
                                               ? (conv.last_message.is_mine ? '{{ __('Tu') }}: ' : conv.last_message.sender_name.split(' ')[0] + ': ')
                                               : (conv.last_message.is_mine ? '{{ __('Tu') }}: ' : ''))
                                             + (conv.last_message ? conv.last_message.message : '')
                                           : ''">
                                    </p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Area de mensajes --}}
            <div class="lg:col-span-2 card relative"
                 @dragenter.prevent="if(selectedUserId||selectedGroupId){dragCounter++;isDraggingFile=true}"
                 @dragleave.prevent="dragCounter--;if(dragCounter<=0){isDraggingFile=false;dragCounter=0}"
                 @dragover.prevent
                 @drop.prevent="handleFileDrop($event)">
                {{-- Drop overlay --}}
                <div x-show="isDraggingFile" x-cloak
                     class="absolute inset-0 z-30 bg-mf-primary/10 border-2 border-dashed border-mf-primary rounded-xl flex items-center justify-center pointer-events-none">
                    <div class="text-center">
                        <svg class="w-12 h-12 mx-auto text-mf-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-mf-primary font-medium">{{ __('Suelta la imagen aqui') }}</p>
                    </div>
                </div>
                <div class="card-body flex flex-col" style="min-height: 500px;">
                    {{-- Header del chat: modo directo --}}
                    <div x-show="chatMode === 'direct' && selectedUserId" class="flex items-center justify-between pb-4 border-b border-theme">
                        <div class="flex items-center gap-3">
                            <template x-if="selectedUserPhoto">
                                <img :src="selectedUserPhoto" class="w-10 h-10 rounded-full object-cover">
                            </template>
                            <template x-if="!selectedUserPhoto">
                                <div class="w-10 h-10 rounded-full bg-mf-primary text-white flex items-center justify-center text-lg font-bold"
                                     x-text="selectedUserName ? selectedUserName.charAt(0).toUpperCase() : ''">
                                </div>
                            </template>
                            <div>
                                <h3 class="font-semibold text-theme" x-text="selectedUserName"></h3>
                                <span class="text-xs text-green-500" x-show="isUserOnline(selectedUserId)">{{ __('En linea') }}</span>
                            </div>
                        </div>
                        {{-- Botones de llamada --}}
                        <div class="flex items-center gap-2" x-show="isUserOnline(selectedUserId)">
                            <button @click="initiateCall('voice')"
                                    class="p-2 rounded-full hover:bg-green-100 dark:hover:bg-green-900/30 text-green-600 transition-colors"
                                    title="{{ __('Llamada de voz') }}"
                                    :disabled="callState !== 'idle'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </button>
                            <button @click="initiateCall('video')"
                                    class="p-2 rounded-full hover:bg-blue-100 dark:hover:bg-blue-900/30 text-blue-600 transition-colors"
                                    title="{{ __('Videollamada') }}"
                                    :disabled="callState !== 'idle'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Header del chat: modo grupo --}}
                    <div x-show="chatMode === 'group' && selectedGroupId" class="flex items-center justify-between pb-4 border-b border-theme">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-purple-500 text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-theme" x-text="selectedUserName"></h3>
                                <span class="text-xs text-theme-secondary" x-text="groupParticipants.length + ' {{ __('participantes') }}'"></span>
                            </div>
                        </div>
                        <button @click="showGroupInfo = !showGroupInfo"
                                class="p-2 rounded-full hover:bg-theme-secondary/20 transition-colors"
                                :class="showGroupInfo ? 'text-mf-primary' : 'text-theme-secondary'"
                                title="{{ __('Info del grupo') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Panel info de grupo --}}
                    <div x-show="showGroupInfo && chatMode === 'group'" x-cloak
                         class="border-b border-theme py-3 space-y-3">
                        <div class="space-y-1 max-h-40 overflow-y-auto">
                            <template x-for="p in groupParticipants" :key="'gp-' + p.id">
                                <div class="flex items-center gap-2 px-2 py-1">
                                    <template x-if="p.photo">
                                        <img :src="p.photo" class="w-6 h-6 rounded-full object-cover">
                                    </template>
                                    <template x-if="!p.photo">
                                        <div class="w-6 h-6 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold"
                                             x-text="p.name.charAt(0).toUpperCase()"></div>
                                    </template>
                                    <span class="text-sm text-theme" x-text="p.name"></span>
                                    <span x-show="p.role === 'admin'" class="text-[10px] bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 px-1.5 py-0.5 rounded-full">Admin</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex items-center gap-2 px-2">
                            <button @click="leaveCurrentGroup()"
                                    class="text-xs text-red-500 hover:text-red-700 transition-colors">
                                {{ __('Salir del grupo') }}
                            </button>
                        </div>
                    </div>

                    {{-- Seleccionar conversacion --}}
                    <div x-show="!selectedUserId && !selectedGroupId" class="flex-1 flex items-center justify-center">
                        <div class="text-center text-theme-secondary">
                            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <p>{{ __('Selecciona una conversacion para empezar') }}</p>
                        </div>
                    </div>

                    {{-- Banner: solicitud de chat necesaria --}}
                    <div x-show="chatMode === 'direct' && selectedUserId && chatAuthStatus === 'none'" x-cloak
                         class="mx-1 mt-3 p-3 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <div class="flex items-center gap-2 text-sm text-blue-800 dark:text-blue-200">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ __('Este usuario no es parte de tu familia. Tu primer mensaje sera una solicitud de chat.') }}</span>
                        </div>
                    </div>

                    {{-- Banner: solicitud pendiente --}}
                    <div x-show="chatMode === 'direct' && selectedUserId && chatAuthStatus === 'pending'" x-cloak
                         class="mx-1 mt-3 p-3 bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                        <div class="flex items-center gap-2 text-sm text-yellow-800 dark:text-yellow-200">
                            <svg class="w-5 h-5 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ __('Solicitud de chat pendiente. Te notificaremos cuando responda.') }}</span>
                        </div>
                    </div>

                    {{-- Mensajes --}}
                    <div x-show="selectedUserId || selectedGroupId" x-ref="messagesContainer"
                         class="chat-scrollbar flex-1 overflow-y-auto py-4 pr-1 space-y-3"
                         style="max-height: calc(100dvh - 380px); min-height: 200px; scrollbar-width: thin; scrollbar-color: rgba(156,163,175,0.4) transparent;">
                        <div x-show="loadingMessages" class="text-center py-4">
                            <svg class="animate-spin h-5 w-5 mx-auto text-theme-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>

                        <template x-for="msg in messages" :key="msg.id">
                            <div class="flex" :class="msg.is_mine ? 'justify-end' : 'justify-start'">
                                <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg"
                                     :class="msg.is_mine
                                         ? 'bg-mf-primary text-white rounded-br-none'
                                         : 'bg-theme-secondary/20 text-theme rounded-bl-none'">
                                    {{-- Nombre del sender en grupo --}}
                                    <template x-if="chatMode === 'group' && !msg.is_mine">
                                        <p class="text-xs font-semibold mb-1"
                                           :class="msg.is_mine ? 'text-white/80' : 'text-purple-600 dark:text-purple-400'"
                                           x-text="msg.sender_name ? msg.sender_name.split(' ')[0] : ''"></p>
                                    </template>
                                    {{-- Imagen adjunta --}}
                                    <template x-if="msg.attachment_url">
                                        <div class="mb-1">
                                            <img :src="msg.attachment_url"
                                                 @click="openLightbox(msg.attachment_url)"
                                                 class="max-w-full rounded-lg cursor-zoom-in hover:opacity-90 transition-opacity"
                                                 style="max-height: 200px;"
                                                 loading="lazy">
                                        </div>
                                    </template>
                                    {{-- Texto con URLs clicables --}}
                                    <template x-if="msg.message">
                                        <p class="text-sm break-words" x-html="renderMessage(msg.message)"></p>
                                    </template>
                                    <p class="text-xs mt-1 opacity-70"
                                       x-text="formatTime(msg.created_at)"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Input oculto para adjuntar imagen --}}
                    <input type="file" x-ref="attachmentInput"
                           @change="handleAttachmentSelect($event)"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           class="hidden">

                    {{-- Input de mensaje --}}
                    {{-- Formulario: estado pendiente --}}
                    <div x-show="chatMode === 'direct' && selectedUserId && chatAuthStatus === 'pending'" x-cloak class="pt-4 border-t border-theme text-center py-3">
                        <p class="text-sm text-theme-secondary">{{ __('Esperando respuesta a tu solicitud de chat...') }}</p>
                    </div>

                    {{-- Formulario: estado normal o solicitud --}}
                    <div x-show="(selectedUserId || selectedGroupId) && chatAuthStatus !== 'pending'" class="pt-4 border-t border-theme">
                        {{-- Preview de adjunto --}}
                        <div x-show="attachmentPreviewUrl" x-cloak class="pb-2 flex items-center gap-3">
                            <div class="relative">
                                <img :src="attachmentPreviewUrl"
                                     class="w-16 h-16 object-cover rounded-lg border border-theme">
                                <button type="button" @click="removeAttachment()"
                                        class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600">
                                    &times;
                                </button>
                            </div>
                            <span class="text-xs text-theme-secondary truncate" x-text="attachmentFile ? attachmentFile.name : ''"></span>
                        </div>

                        <form @submit.prevent="sendMessage()" class="flex items-end gap-1">
                            {{-- Emoji picker (oculto en modo solicitud) --}}
                            <div x-show="chatAuthStatus !== 'none'" class="relative" @click.outside="showEmojiPicker = false">
                                <button type="button"
                                        @click="showEmojiPicker = !showEmojiPicker"
                                        class="p-2 text-theme-secondary hover:text-theme transition-colors"
                                        title="{{ __('Emoji') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </button>
                                <div x-show="showEmojiPicker" x-cloak x-transition
                                     class="absolute bottom-full left-0 mb-2 bg-theme-card rounded-xl shadow-2xl border border-theme z-20"
                                     style="width: 280px; max-width: calc(100vw - 2rem);">
                                    {{-- Tabs de categorias --}}
                                    <div class="flex border-b border-theme">
                                        <template x-for="(cat, idx) in emojiCategories" :key="cat.name">
                                            <button type="button"
                                                    @click="emojiTab = idx"
                                                    class="flex-1 py-2 text-center text-sm transition-colors"
                                                    :class="emojiTab === idx ? 'text-mf-primary border-b-2 border-mf-primary font-semibold' : 'text-theme-muted hover:text-theme'">
                                                <span x-text="cat.icon"></span>
                                            </button>
                                        </template>
                                    </div>
                                    {{-- Grid de emojis --}}
                                    <div class="chat-scrollbar p-2 overflow-y-auto" style="height: 180px;">
                                        <div style="display: grid; grid-template-columns: repeat(8, 1fr); gap: 2px;">
                                            <template x-for="em in emojiCategories[emojiTab].emojis" :key="em">
                                                <button type="button"
                                                        @click="insertEmoji(em)"
                                                        class="w-8 h-8 flex items-center justify-center text-lg hover:bg-theme-hover rounded cursor-pointer transition-colors"
                                                        x-text="em">
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boton adjuntar imagen (oculto en modo solicitud) --}}
                            <button x-show="chatAuthStatus !== 'none'" type="button"
                                    @click="$refs.attachmentInput.click()"
                                    class="p-2 text-theme-secondary hover:text-theme transition-colors"
                                    title="{{ __('Adjuntar imagen') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </button>

                            {{-- Input de texto --}}
                            <textarea x-ref="messageInput"
                                      x-model="newMessage"
                                      :placeholder="chatAuthStatus === 'none' ? '{{ __('Escribe tu mensaje de solicitud...') }}' : (attachmentFile ? '{{ __('Agrega un mensaje (opcional)...') }}' : '{{ __('Escribe un mensaje...') }}')"
                                      class="input-field flex-1 resize-none overflow-hidden"
                                      maxlength="2000"
                                      autocomplete="off"
                                      rows="1"
                                      style="min-height: 38px; max-height: 120px;"
                                      @paste="handlePaste($event)"
                                      @input="$el.style.height='38px'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px'"
                                      @keydown.enter.exact.prevent="if(newMessage.trim() || attachmentFile) $el.closest('form').requestSubmit()"
                                      @keydown.ctrl.enter.prevent="newMessage += '\n'; $nextTick(() => { $el.style.height='38px'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px' })"
                                      @keydown.shift.enter.prevent="newMessage += '\n'; $nextTick(() => { $el.style.height='38px'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px' })"></textarea>

                            {{-- Boton enviar / solicitar --}}
                            <button type="submit"
                                    class="btn-primary px-4"
                                    :disabled="(!newMessage.trim() && !attachmentFile) || sending"
                                    :title="chatAuthStatus === 'none' ? '{{ __('Enviar solicitud de chat') }}' : '{{ __('Enviar') }}'">
                                <span x-show="chatAuthStatus === 'none' && !sending" class="text-xs font-medium whitespace-nowrap">{{ __('Solicitar') }}</span>
                                <svg x-show="chatAuthStatus !== 'none' && !sending" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <svg x-show="sending" class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Lightbox de imagen --}}
            <template x-teleport="body">
                <div x-show="lightboxUrl" x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @keydown.escape.window="closeLightbox()"
                     class="fixed inset-0 z-[60] flex items-center justify-center bg-black/85">

                    {{-- Boton cerrar --}}
                    <button @click="closeLightbox()"
                            class="absolute top-4 right-4 z-10 w-10 h-10 flex items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    {{-- Controles de zoom --}}
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2 bg-black/50 rounded-full px-4 py-2">
                        <button @click="lightboxZoomOut()" class="w-8 h-8 flex items-center justify-center text-white hover:text-gray-300 transition-colors" title="{{ __('Alejar') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <span class="text-white text-sm min-w-[3rem] text-center" x-text="Math.round(lightboxZoom * 100) + '%'"></span>
                        <button @click="lightboxZoomIn()" class="w-8 h-8 flex items-center justify-center text-white hover:text-gray-300 transition-colors" title="{{ __('Acercar') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                        <button @click="lightboxZoomReset()" class="w-8 h-8 flex items-center justify-center text-white hover:text-gray-300 transition-colors" title="{{ __('Restablecer') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                        </button>
                        <a :href="lightboxUrl" target="_blank" rel="noopener noreferrer"
                           class="w-8 h-8 flex items-center justify-center text-white hover:text-gray-300 transition-colors" title="{{ __('Abrir original') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Imagen con zoom y pan --}}
                    <div class="w-full h-full flex items-center justify-center overflow-hidden"
                         @click.self="closeLightbox()"
                         @wheel.prevent="lightboxWheel($event)"
                         @mousedown.prevent="lightboxStartPan($event)"
                         @mousemove.prevent="lightboxMovePan($event)"
                         @mouseup="lightboxEndPan()"
                         @mouseleave="lightboxEndPan()"
                         @touchstart.prevent="lightboxStartPan($event)"
                         @touchmove.prevent="lightboxMovePan($event)"
                         @touchend="lightboxEndPan()">
                        <img :src="lightboxUrl"
                             class="max-w-none select-none"
                             :class="lightboxPanning ? 'cursor-grabbing' : (lightboxZoom > 1 ? 'cursor-grab' : 'cursor-zoom-in')"
                             :style="'transform: scale(' + lightboxZoom + ') translate(' + lightboxPanX + 'px, ' + lightboxPanY + 'px)'"
                             @click.stop="if (lightboxZoom === 1) { lightboxZoomIn(); } else if (!lightboxPanning) { lightboxZoomReset(); }"
                             @dblclick.stop="lightboxZoom === 1 ? lightboxZoomTo(3) : lightboxZoomReset()">
                    </div>
                </div>
            </template>

            {{-- Modal: Crear grupo --}}
            <template x-teleport="body">
                <div x-show="showCreateGroup" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                     @click.self="showCreateGroup = false">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl max-h-[85vh] flex flex-col">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-theme">{{ __('Crear grupo') }}</h3>
                            <button @click="showCreateGroup = false" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Nombre del grupo --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-theme-secondary mb-1">{{ __('Nombre del grupo') }}</label>
                            <input type="text" x-model="newGroupName" maxlength="100"
                                   class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-theme text-sm focus:ring-mf-primary focus:border-mf-primary"
                                   placeholder="{{ __('Ej: Familia Llaguno') }}">
                        </div>

                        {{-- Lista de usuarios seleccionables --}}
                        <div class="mb-4 flex-1 overflow-hidden">
                            <label class="block text-sm font-medium text-theme-secondary mb-1">{{ __('Participantes') }}</label>
                            <div class="space-y-1 max-h-60 overflow-y-auto chat-scrollbar">
                                {{-- Familia --}}
                                <template x-for="user in familyUsers" :key="'cg-fam-' + user.id">
                                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/10 cursor-pointer">
                                        <input type="checkbox" :value="user.id"
                                               x-model.number="newGroupParticipants"
                                               class="rounded border-gray-300 text-mf-primary focus:ring-mf-primary">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-6 h-6 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-6 h-6 rounded-full bg-mf-primary text-white flex items-center justify-center text-xs font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()"></div>
                                        </template>
                                        <span class="text-sm text-theme" x-text="user.name"></span>
                                        <span class="text-[10px] text-green-600 bg-green-100 dark:bg-green-900/30 px-1.5 py-0.5 rounded-full">{{ __('Familia') }}</span>
                                    </label>
                                </template>
                                {{-- Comunidad --}}
                                <template x-for="user in communityUsers" :key="'cg-com-' + user.id">
                                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/10 cursor-pointer">
                                        <input type="checkbox" :value="user.id"
                                               x-model.number="newGroupParticipants"
                                               class="rounded border-gray-300 text-mf-primary focus:ring-mf-primary">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-6 h-6 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-6 h-6 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()"></div>
                                        </template>
                                        <span class="text-sm text-theme" x-text="user.name"></span>
                                    </label>
                                </template>
                                {{-- Publico --}}
                                <template x-for="user in publicUsers" :key="'cg-pub-' + user.id">
                                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/10 cursor-pointer">
                                        <input type="checkbox" :value="user.id"
                                               x-model.number="newGroupParticipants"
                                               class="rounded border-gray-300 text-mf-primary focus:ring-mf-primary">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-6 h-6 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-6 h-6 rounded-full bg-blue-400 text-white flex items-center justify-center text-xs font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()"></div>
                                        </template>
                                        <span class="text-sm text-theme" x-text="user.name"></span>
                                    </label>
                                </template>
                                <p x-show="familyUsers.length === 0 && communityUsers.length === 0 && publicUsers.length === 0"
                                   class="text-sm text-theme-secondary text-center py-4">
                                    {{ __('No hay usuarios en linea') }}
                                </p>
                            </div>
                        </div>

                        {{-- Seleccionados count + boton crear --}}
                        <div class="flex items-center justify-between pt-3 border-t border-theme">
                            <span class="text-xs text-theme-secondary"
                                  x-text="newGroupParticipants.length + ' {{ __('seleccionados') }}'"></span>
                            <button @click="submitCreateGroup()"
                                    :disabled="creatingGroup || !newGroupName.trim() || newGroupParticipants.length === 0"
                                    class="px-4 py-2 bg-mf-primary text-white rounded-lg text-sm font-medium hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!creatingGroup">{{ __('Crear grupo') }}</span>
                                <span x-show="creatingGroup">{{ __('Creando...') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Overlay: Llamada entrante --}}
            <template x-teleport="body">
                <div x-show="callState === 'incoming'" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center max-w-sm mx-4 shadow-2xl">
                        <div class="mb-4">
                            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden animate-pulse ring-4 ring-green-400">
                                <template x-if="callPeerPhoto">
                                    <img :src="callPeerPhoto" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!callPeerPhoto">
                                    <div class="w-full h-full bg-mf-primary text-white flex items-center justify-center text-3xl font-bold"
                                         x-text="callPeerName ? callPeerName.charAt(0).toUpperCase() : '?'"></div>
                                </template>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-theme mb-1" x-text="callPeerName"></h3>
                        <p class="text-theme-secondary mb-6">
                            <span x-show="callType === 'video'">{{ __('Videollamada entrante...') }}</span>
                            <span x-show="callType === 'voice'">{{ __('Llamada de voz entrante...') }}</span>
                        </p>
                        <div class="flex justify-center gap-6">
                            <button @click="rejectCall()"
                                    class="w-14 h-14 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow-lg transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            <button @click="acceptCall()"
                                    class="w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 text-white flex items-center justify-center shadow-lg animate-bounce transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Overlay: Llamando / Conectando --}}
            <template x-teleport="body">
                <div x-show="callState === 'calling' || callState === 'connecting'" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center max-w-sm mx-4 shadow-2xl">
                        <div class="mb-4">
                            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden ring-4 animate-pulse"
                                 :class="callState === 'connecting' ? 'ring-green-400' : 'ring-blue-400'">
                                <template x-if="callPeerPhoto">
                                    <img :src="callPeerPhoto" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!callPeerPhoto">
                                    <div class="w-full h-full bg-mf-primary text-white flex items-center justify-center text-3xl font-bold"
                                         x-text="callPeerName ? callPeerName.charAt(0).toUpperCase() : '?'"></div>
                                </template>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-theme mb-1" x-text="callPeerName"></h3>
                        <p class="text-theme-secondary mb-6">
                            <span x-show="callState === 'calling'">{{ __('Llamando...') }}</span>
                            <span x-show="callState === 'connecting'">{{ __('Conectando...') }}</span>
                        </p>
                        <button @click="endCall()"
                                class="w-14 h-14 mx-auto rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow-lg transition-colors">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </template>

            {{-- Overlay: Invitacion a llamada grupal --}}
            <template x-teleport="body">
                <div x-show="callState === 'room-invite'" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center max-w-sm mx-4 shadow-2xl">
                        <div class="mb-4">
                            <div class="w-20 h-20 mx-auto rounded-full overflow-hidden animate-pulse ring-4 ring-purple-400">
                                <div class="w-full h-full bg-purple-500 text-white flex items-center justify-center">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-theme mb-1" x-text="roomInviterName"></h3>
                        <p class="text-theme-secondary mb-3">
                            <span x-show="callType === 'video'">{{ __('te invita a una videollamada grupal') }}</span>
                            <span x-show="callType === 'voice'">{{ __('te invita a una llamada de voz grupal') }}</span>
                        </p>
                        {{-- Participantes actuales --}}
                        <div class="mb-4" x-show="roomInviteParticipants.length > 0">
                            <p class="text-xs text-theme-muted mb-2">{{ __('Participantes') }}:</p>
                            <div class="flex justify-center gap-2 flex-wrap">
                                <template x-for="p in roomInviteParticipants" :key="p.id">
                                    <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-700 rounded-full px-2 py-1">
                                        <template x-if="p.photo">
                                            <img :src="p.photo" class="w-5 h-5 rounded-full object-cover">
                                        </template>
                                        <template x-if="!p.photo">
                                            <div class="w-5 h-5 rounded-full bg-mf-primary text-white flex items-center justify-center text-xs font-bold"
                                                 x-text="p.name.charAt(0).toUpperCase()"></div>
                                        </template>
                                        <span class="text-xs text-theme" x-text="p.name.split(' ')[0]"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="flex justify-center gap-6">
                            <button @click="respondToRoomInvite(false)"
                                    class="w-14 h-14 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow-lg transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            <button @click="respondToRoomInvite(true)"
                                    class="w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 text-white flex items-center justify-center shadow-lg animate-bounce transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Overlay: Llamada activa (multi-peer) --}}
            <template x-teleport="body">
                <div x-show="callState === 'active'" x-cloak
                     class="fixed inset-0 z-50 flex flex-col bg-gray-900">

                    {{-- Video grid --}}
                    <div class="flex-1 relative overflow-hidden" x-show="callType === 'video'">
                        <div class="absolute inset-0 grid gap-1 p-1"
                             :class="videoGridClass()">
                            <template x-for="peerId in Object.keys(peers)" :key="'vid-' + peerId">
                                <div class="relative bg-gray-800 rounded-lg overflow-hidden min-h-0">
                                    <video :x-ref="'remoteVideo_' + peerId" autoplay playsinline
                                           class="w-full h-full object-contain"
                                           x-effect="attachRemoteStream(peerId, $el)"></video>
                                    <div class="absolute bottom-2 left-2 bg-black/50 rounded px-2 py-0.5">
                                        <span class="text-white text-xs" x-text="peers[peerId]?.name || ''"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Video local (mini esquina) --}}
                        <div class="absolute top-4 right-4 w-36 h-28 rounded-lg overflow-hidden shadow-lg border-2 border-white/20 z-10 cursor-move"
                             style="touch-action: none;">
                            <video x-ref="localVideo" autoplay playsinline muted
                                   class="w-full h-full object-cover"
                                   :class="isCameraOff ? 'hidden' : ''"></video>
                            <div x-show="isCameraOff" class="w-full h-full bg-gray-700 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Solo voz: avatares --}}
                    <div class="flex-1 flex items-center justify-center" x-show="callType === 'voice'">
                        <div class="flex flex-wrap justify-center gap-8">
                            <template x-for="peerId in Object.keys(peers)" :key="'aud-' + peerId">
                                <div class="text-center">
                                    <div class="w-24 h-24 mx-auto rounded-full overflow-hidden ring-4 ring-green-400 mb-2">
                                        <template x-if="peers[peerId]?.photo">
                                            <img :src="peers[peerId].photo" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!peers[peerId]?.photo">
                                            <div class="w-full h-full bg-mf-primary text-white flex items-center justify-center text-3xl font-bold"
                                                 x-text="peers[peerId]?.name ? peers[peerId].name.charAt(0).toUpperCase() : '?'"></div>
                                        </template>
                                    </div>
                                    <p class="text-white text-sm" x-text="peers[peerId]?.name || ''"></p>
                                    {{-- Audio element para cada peer --}}
                                    <audio :x-ref="'remoteAudio_' + peerId" autoplay
                                           x-effect="attachRemoteStream(peerId, $el)"></audio>
                                </div>
                            </template>
                            {{-- Timer central si solo hay 1 peer --}}
                            <div class="absolute bottom-24 left-1/2 -translate-x-1/2">
                                <p class="text-gray-300 text-lg" x-text="formatDuration(callDuration)"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Warning: mas de 4 participantes --}}
                    <div x-show="Object.keys(peers).length + 1 > 4" x-cloak
                         class="mx-4 mt-2 p-2 bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                        <div class="flex items-center gap-2 text-sm text-yellow-800 dark:text-yellow-200">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>{{ __('Mas de 4 participantes pueden afectar la calidad de la llamada.') }}</span>
                        </div>
                    </div>

                    {{-- Controles de llamada --}}
                    <div class="bg-gray-800/90 px-6 py-4">
                        {{-- Participantes y timer --}}
                        <div class="flex items-center justify-center gap-4 mb-3">
                            <p class="text-gray-300 text-sm" x-text="formatDuration(callDuration)"></p>
                            <span class="text-gray-500">|</span>
                            <p class="text-gray-400 text-sm"
                               x-text="Object.keys(peers).length + 1 + ' {{ __('participantes') }}'"></p>
                        </div>
                        <div class="flex items-center justify-center gap-4">
                            <button @click="toggleMute()"
                                    class="w-12 h-12 rounded-full flex items-center justify-center transition-colors"
                                    :class="isMuted ? 'bg-red-500 text-white' : 'bg-gray-600 text-white hover:bg-gray-500'">
                                <svg x-show="!isMuted" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                </svg>
                                <svg x-show="isMuted" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/>
                                </svg>
                            </button>
                            <button x-show="callType === 'video'" @click="toggleCamera()"
                                    class="w-12 h-12 rounded-full flex items-center justify-center transition-colors"
                                    :class="isCameraOff ? 'bg-red-500 text-white' : 'bg-gray-600 text-white hover:bg-gray-500'">
                                <svg x-show="!isCameraOff" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <svg x-show="isCameraOff" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                            </button>
                            {{-- Agregar participante --}}
                            <button @click="showAddParticipant = !showAddParticipant"
                                    class="w-12 h-12 rounded-full flex items-center justify-center transition-colors"
                                    :class="showAddParticipant ? 'bg-purple-500 text-white' : 'bg-gray-600 text-white hover:bg-gray-500'"
                                    title="{{ __('Agregar participante') }}">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </button>
                            <button @click="endCall()"
                                    class="w-14 h-14 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow-lg transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M5 3a2 2 0 00-2 2v1c0 8.284 6.716 15 15 15h1a2 2 0 002-2v-3.28a1 1 0 00-.684-.948l-4.493-1.498a1 1 0 00-1.21.502l-1.13 2.257a11.042 11.042 0 01-5.516-5.516l2.257-1.13a1 1 0 00.502-1.21L8.228 3.684A1 1 0 007.28 3H5z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Panel: Agregar participante --}}
                    <div x-show="showAddParticipant" x-cloak
                         class="chat-scrollbar absolute top-4 left-4 bg-white dark:bg-gray-800 rounded-xl shadow-2xl p-4 w-72 max-h-80 overflow-y-auto z-20">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-theme text-sm">{{ __('Agregar participante') }}</h4>
                            <button @click="showAddParticipant = false" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div class="space-y-1">
                            <template x-for="user in availableUsersForRoom" :key="'add-' + user.id">
                                <button @click="addParticipantToCall(user.id)"
                                        class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-theme-secondary/20 transition-colors text-left">
                                    <div class="relative">
                                        <template x-if="user.photo">
                                            <img :src="user.photo" class="w-8 h-8 rounded-full object-cover">
                                        </template>
                                        <template x-if="!user.photo">
                                            <div class="w-8 h-8 rounded-full bg-mf-primary text-white flex items-center justify-center text-sm font-bold"
                                                 x-text="user.name.charAt(0).toUpperCase()"></div>
                                        </template>
                                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></div>
                                    </div>
                                    <span class="text-sm text-theme" x-text="user.name"></span>
                                </button>
                            </template>
                            <p x-show="availableUsersForRoom.length === 0" class="text-xs text-theme-secondary text-center py-2">
                                {{ __('No hay usuarios disponibles') }}
                            </p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('styles')
    <style>
        /* Scrollbar discreto para Chrome/Safari/Edge */
        .chat-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .chat-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .chat-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.4);
            border-radius: 3px;
        }
        .chat-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(156, 163, 175, 0.6);
        }
    </style>
    @endpush

    @push('scripts')
    <script>
    function chatApp() {
        return {
            // Chat
            conversations: [],
            onlineUsers: [],
            familyUsers: [],
            communityUsers: [],
            publicUsers: [],
            messages: [],
            selectedUserId: null,
            selectedUserName: '',
            selectedUserPhoto: null,
            newMessage: '',
            sending: false,
            loadingConversations: true,
            loadingMessages: false,
            pollInterval: null,
            messagePollInterval: null,

            // Autorizacion de chat
            chatAuthStatus: 'family',
            authChecking: false,
            isCurrentUserAdmin: {{ Auth::user()->isAdmin() ? 'true' : 'false' }},

            // Chat grupal
            chatMode: 'direct', // 'direct' | 'group'
            selectedGroupId: null,
            groupParticipants: [],
            allConversations: [],
            showCreateGroup: false,
            showGroupInfo: false,
            newGroupName: '',
            newGroupParticipants: [],
            creatingGroup: false,

            // Emoji picker
            showEmojiPicker: false,
            emojiTab: 0,
            emojiCategories: [
                { name: '{{ __("Caras") }}', icon: '😀', emojis: ['😀','😂','🥹','😊','😍','🥰','😘','😜','🤪','😎','🤩','🥳','😢','😭','😤','😡','🤯','😱','🥶','🤔','🤫','🤭','😏','😴','🤢','🤮','😷','🤒','🤕','🥴'] },
                { name: '{{ __("Manos") }}', icon: '👋', emojis: ['👍','👎','👏','🙌','🤝','✌️','🤞','🫶','❤️','💔','💕','💪','🙏','👋','✋','🫡','🤙'] },
                { name: '{{ __("Objetos") }}', icon: '🎉', emojis: ['🎉','🎊','🎂','🎁','🔥','⭐','💡','📷','📸','🏠','🌳','🌺','🐶','🐱','☀️','🌙','⛅','🌈'] },
                { name: '{{ __("Comida") }}', icon: '☕', emojis: ['☕','🍺','🍷','🍕','🍔','🌮','🍰','🍎','🥑','🍳'] },
            ],

            // Adjunto de imagen
            attachmentFile: null,
            attachmentPreviewUrl: null,
            isDraggingFile: false,
            dragCounter: 0,

            // Lightbox
            lightboxUrl: null,
            lightboxZoom: 1,
            lightboxPanning: false,
            lightboxPanX: 0,
            lightboxPanY: 0,
            _lbStartX: 0,
            _lbStartY: 0,
            _lbStartPanX: 0,
            _lbStartPanY: 0,

            // WebRTC
            callState: 'idle', // idle, calling, incoming, room-invite, active
            callType: 'video', // voice, video
            callPeerId: null,
            callPeerName: '',
            callPeerPhoto: null,
            callDuration: 0,
            callDurationInterval: null,
            callTimeoutHandle: null,
            localStream: null,
            isMuted: false,
            isCameraOff: false,
            signalPollInterval: null,
            _ringtoneOscillators: [],

            // Multi-peer
            peers: {},          // Map<peerId, {pc, remoteStream, name, photo, _pendingIce, _hasRemoteDesc}>
            roomId: null,
            showAddParticipant: false,
            _globalPendingIce: {},

            // Room invite state
            roomInviterName: '',
            roomInviteRoomId: null,
            roomInviteParticipants: [],

            async init() {
                await Promise.all([this.fetchOnline(), this.fetchConversations()]);

                // Poll para usuarios en linea cada 30s
                this.pollInterval = setInterval(() => this.fetchOnline(), 30000);

                // Heartbeat cada 30s
                this.heartbeat();
                setInterval(() => this.heartbeat(), 30000);

                // Poll de senales WebRTC cada 3s (se acelera a 1s durante llamadas)
                this.startSignalPolling();

                // Escuchar evento de abrir chat desde widget
                window.addEventListener('open-chat', (e) => {
                    this.selectUser(e.detail.userId, e.detail.userName, e.detail.userPhoto || null);
                });

                // Check URL para abrir chat con usuario especifico o llamada entrante
                const params = new URLSearchParams(window.location.search);
                const openChatWith = params.get('open_chat');
                if (openChatWith) {
                    const allUsers = [...this.familyUsers, ...this.communityUsers, ...this.publicUsers];
                    const targetUser = allUsers.find(u => u.id == openChatWith);
                    if (targetUser) {
                        this.selectUser(targetUser.id, targetUser.name, targetUser.photo || null);
                    } else {
                        // Buscar en conversaciones existentes
                        const targetConv = this.conversations.find(c => c.user_id == openChatWith);
                        if (targetConv) {
                            this.selectUser(targetConv.user_id, targetConv.name, targetConv.photo || null);
                        } else {
                            this.selectUser(parseInt(openChatWith), '', null);
                        }
                    }
                    window.history.replaceState({}, '', window.location.pathname);
                }

                const incomingCall = params.get('incoming_call');
                if (incomingCall) {
                    window.history.replaceState({}, '', window.location.pathname);
                    const callerId = parseInt(incomingCall);
                    const callerInfo = this.getUserInfo(callerId);
                    this.callPeerId = callerId;
                    this.callPeerName = callerInfo?.name || '{{ __("Usuario") }}';
                    this.callPeerPhoto = callerInfo?.photo || null;
                    this.callType = params.get('call_type') || 'video';
                    this.callState = 'incoming';
                    this.playRingtone('incoming');

                    // Buscar room_id del call-request pendiente
                    this.setSignalPollingSpeed(true);
                }

                // Enviar offline al cerrar pagina
                window.addEventListener('beforeunload', () => {
                    if (this.callState !== 'idle' && this.callState !== 'room-invite') {
                        // Usar sendBeacon para garantizar que la senal se envie al cerrar
                        const peerIds = Object.keys(this.peers);
                        const peerId = peerIds.length > 0 ? parseInt(peerIds[0]) : this.callPeerId;
                        if (peerId) {
                            navigator.sendBeacon('{{ route("call.end") }}', new URLSearchParams({
                                _token: '{{ csrf_token() }}',
                                peer_id: String(peerId),
                                room_id: this.roomId ? String(this.roomId) : '',
                            }));
                        }
                        this.cleanupWebRTC();
                    }
                    navigator.sendBeacon('{{ route("presence.offline") }}', new URLSearchParams({
                        _token: '{{ csrf_token() }}'
                    }));
                });
            },

            // ===================== CHAT =====================

            async heartbeat() {
                try {
                    await fetch('{{ route("presence.heartbeat") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ page: window.location.pathname }),
                    });
                } catch (e) {}
            },

            async fetchOnline() {
                try {
                    const response = await fetch('{{ route("presence.online") }}');
                    if (!response.ok) return;
                    const data = await response.json();
                    this.familyUsers = data.family || [];
                    this.communityUsers = data.community || [];
                    this.publicUsers = data.public || [];
                    this.onlineUsers = [...this.familyUsers, ...this.communityUsers, ...this.publicUsers];
                } catch (e) {}
            },

            async fetchConversations() {
                try {
                    const response = await fetch('{{ route("chat.conversations") }}');
                    if (!response.ok) return;
                    const data = await response.json();
                    this.conversations = data.conversations || [];
                    const groups = data.groups || [];

                    // Merge directas + grupos, ordenados por ultimo mensaje
                    const direct = this.conversations.map(c => ({...c, type: 'direct', _sort: c.last_message?.created_at || ''}));
                    const grp = groups.map(g => ({...g, type: 'group', _sort: g.last_message?.created_at || ''}));
                    this.allConversations = [...direct, ...grp].sort((a, b) => b._sort.localeCompare(a._sort));
                } catch (e) {
                    console.error('Error fetching conversations:', e);
                } finally {
                    this.loadingConversations = false;
                }
            },

            async selectUser(userId, userName, photo) {
                this.chatMode = 'direct';
                this.selectedGroupId = null;
                this.showGroupInfo = false;
                this.selectedUserId = userId;
                this.selectedUserName = userName;
                this.selectedUserPhoto = photo || null;
                this.messages = [];
                this.loadingMessages = true;
                this.chatAuthStatus = 'family';

                // Limpiar poll anterior
                if (this.messagePollInterval) {
                    clearInterval(this.messagePollInterval);
                }

                // Verificar autorizacion si no es admin y no es familia
                if (!this.isCurrentUserAdmin) {
                    const isFam = this.familyUsers.some(u => u.id === userId);
                    if (!isFam) {
                        this.authChecking = true;
                        try {
                            const resp = await fetch(`/chat/auth-status/${userId}`);
                            const data = await resp.json();
                            this.chatAuthStatus = data.status;
                        } catch (e) {
                            this.chatAuthStatus = 'none';
                        }
                        this.authChecking = false;
                    }
                }

                await this.fetchMessages();

                // Poll para nuevos mensajes cada 5s
                this.messagePollInterval = setInterval(() => this.fetchMessages(), 5000);
            },

            async selectGroup(groupId, groupName, participants) {
                this.chatMode = 'group';
                this.selectedUserId = null;
                this.selectedGroupId = groupId;
                this.selectedUserName = groupName;
                this.selectedUserPhoto = null;
                this.groupParticipants = participants || [];
                this.messages = [];
                this.loadingMessages = true;
                this.chatAuthStatus = 'family';
                this.showGroupInfo = false;

                if (this.messagePollInterval) {
                    clearInterval(this.messagePollInterval);
                }

                await this.fetchGroupMessages();
                this.messagePollInterval = setInterval(() => this.fetchGroupMessages(), 5000);
            },

            async fetchGroupMessages() {
                if (!this.selectedGroupId) return;
                try {
                    const response = await fetch(`/chat/group/${this.selectedGroupId}/messages`);
                    if (!response.ok) return;
                    const data = await response.json();
                    const oldCount = this.messages.length;
                    const oldLastId = oldCount > 0 ? this.messages[oldCount - 1].id : 0;
                    this.messages = data.messages || [];

                    if (!this.loadingMessages && this.messages.length > oldCount) {
                        const hasNewIncoming = this.messages.some(m => m.id > oldLastId && !m.is_mine);
                        if (hasNewIncoming && typeof window.ChatNotificationSound !== 'undefined') {
                            window.ChatNotificationSound.play();
                        }
                    }

                    this.loadingMessages = false;
                    this.$nextTick(() => {
                        const container = this.$refs.messagesContainer;
                        if (container) container.scrollTop = container.scrollHeight;
                    });
                } catch (e) {
                    this.loadingMessages = false;
                }
            },

            async submitCreateGroup() {
                if (!this.newGroupName.trim() || this.newGroupParticipants.length === 0 || this.creatingGroup) return;
                this.creatingGroup = true;
                try {
                    const response = await fetch('/chat/group/create', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            name: this.newGroupName.trim(),
                            participant_ids: this.newGroupParticipants,
                        }),
                    });
                    const data = await response.json();
                    if (response.ok && data.group) {
                        this.showCreateGroup = false;
                        this.newGroupName = '';
                        this.newGroupParticipants = [];
                        await this.fetchConversations();
                        this.selectGroup(data.group.id, data.group.name, []);
                    } else {
                        alert(data.error || '{{ __("Error al crear el grupo") }}');
                    }
                } catch (e) {
                    alert('{{ __("Error al crear el grupo") }}');
                } finally {
                    this.creatingGroup = false;
                }
            },

            async leaveCurrentGroup() {
                if (!this.selectedGroupId) return;
                if (!confirm('{{ __("¿Seguro que deseas salir del grupo?") }}')) return;
                try {
                    const response = await fetch(`/chat/group/${this.selectedGroupId}/leave`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                    if (response.ok) {
                        this.selectedGroupId = null;
                        this.chatMode = 'direct';
                        this.selectedUserName = '';
                        this.messages = [];
                        this.showGroupInfo = false;
                        if (this.messagePollInterval) clearInterval(this.messagePollInterval);
                        await this.fetchConversations();
                    }
                } catch (e) {
                    console.error('Error leaving group:', e);
                }
            },

            async fetchMessages() {
                try {
                    const response = await fetch(`/chat/messages/${this.selectedUserId}`);
                    if (!response.ok) return; // Ignorar 429, 500, etc. sin corromper messages
                    const data = await response.json();
                    const oldCount = this.messages.length;
                    const oldLastId = oldCount > 0 ? this.messages[oldCount - 1].id : 0;
                    this.messages = data.messages || [];

                    // Detectar mensajes nuevos entrantes y sonar
                    if (!this.loadingMessages && this.messages.length > oldCount) {
                        const hasNewIncoming = this.messages.some(m => m.id > oldLastId && !m.is_mine);
                        if (hasNewIncoming && typeof window.ChatNotificationSound !== 'undefined') {
                            window.ChatNotificationSound.play();
                        }
                    }

                    // Scroll al final si hay nuevos mensajes
                    if (this.messages.length > oldCount || this.loadingMessages) {
                        this.$nextTick(() => this.scrollToBottom());
                    }
                } catch (e) {
                    console.error('Error fetching messages:', e);
                } finally {
                    this.loadingMessages = false;
                }
            },

            async sendMessage() {
                if ((!this.newMessage.trim() && !this.attachmentFile) || this.sending) return;

                this.sending = true;
                try {
                    const formData = new FormData();
                    if (this.newMessage.trim()) {
                        formData.append('message', this.newMessage.trim());
                    }
                    if (this.attachmentFile) {
                        formData.append('attachment', this.attachmentFile);
                    }

                    let url;
                    if (this.chatMode === 'group' && this.selectedGroupId) {
                        url = `/chat/group/${this.selectedGroupId}/send`;
                    } else {
                        formData.append('recipient_id', this.selectedUserId);
                        url = '{{ route("chat.send") }}';
                    }

                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    if (response.ok) {
                        const data = await response.json();
                        this.messages.push(data.message);
                        this.newMessage = '';
                        this.removeAttachment();
                        this.$nextTick(() => this.scrollToBottom());
                        this.fetchConversations();
                    } else if (response.status === 202) {
                        // Solicitud de chat enviada
                        const data = await response.json();
                        this.chatAuthStatus = 'pending';
                        this.newMessage = '';
                        this.removeAttachment();
                    } else if (response.status === 403) {
                        const errData = await response.json().catch(() => ({}));
                        if (errData.auth_status === 'pending') {
                            this.chatAuthStatus = 'pending';
                        }
                        if (errData.error) alert(errData.error);
                    } else {
                        const errData = await response.json().catch(() => ({}));
                        if (errData.error) alert(errData.error);
                    }
                } catch (e) {
                    console.error('Error sending message:', e);
                } finally {
                    this.sending = false;
                }
            },

            scrollToBottom() {
                const container = this.$refs.messagesContainer;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            },

            isUserOnline(userId) {
                return this.onlineUsers.some(u => u.id === userId);
            },

            formatTime(isoString) {
                const date = new Date(isoString);
                const now = new Date();
                const isToday = date.toDateString() === now.toDateString();

                if (isToday) {
                    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                }
                return date.toLocaleDateString([], { month: 'short', day: 'numeric' }) + ' ' +
                       date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            },

            // ===================== EMOJI & ATTACHMENTS =====================

            insertEmoji(emoji) {
                this.newMessage += emoji;
                this.showEmojiPicker = false;
                this.$nextTick(() => {
                    this.$refs.messageInput.focus();
                });
            },

            renderMessage(text) {
                if (!text) return '';
                // 1. HTML-escape todo el texto
                const escaped = text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
                // 2. Detectar URLs y envolver en <a>
                const urlRegex = /(https?:\/\/[^\s<>&"']+)/gi;
                const withLinks = escaped.replace(urlRegex, function(url) {
                    const displayUrl = url.length > 50 ? url.substring(0, 47) + '...' : url;
                    return '<a href="' + url + '" target="_blank" rel="noopener noreferrer" '
                         + 'class="underline break-all hover:opacity-80" '
                         + 'onclick="event.stopPropagation()">'
                         + displayUrl + '</a>';
                });
                // 3. Convertir saltos de linea en <br>
                return withLinks.replace(/\n/g, '<br>');
            },

            validateAndAttachFile(file) {
                if (!file) return false;
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('{{ __("Formato permitido: JPG, PNG, GIF o WebP.") }}');
                    return false;
                }
                if (file.size > 3 * 1024 * 1024) {
                    alert('{{ __("La imagen no debe superar 3 MB.") }}');
                    return false;
                }
                this.removeAttachment();
                this.attachmentFile = file;
                this.attachmentPreviewUrl = URL.createObjectURL(file);
                return true;
            },

            handleAttachmentSelect(event) {
                const file = event.target.files[0];
                if (!this.validateAndAttachFile(file)) {
                    event.target.value = '';
                }
            },

            handleFileDrop(event) {
                this.isDraggingFile = false;
                this.dragCounter = 0;
                if (!this.selectedUserId) return;

                const file = event.dataTransfer.files[0];
                if (file) {
                    this.validateAndAttachFile(file);
                    this.$nextTick(() => {
                        if (this.$refs.messageInput) this.$refs.messageInput.focus();
                    });
                }
            },

            handlePaste(event) {
                const items = event.clipboardData && event.clipboardData.items;
                if (!items) return;

                for (let i = 0; i < items.length; i++) {
                    if (items[i].type.startsWith('image/')) {
                        event.preventDefault();
                        const file = items[i].getAsFile();
                        this.validateAndAttachFile(file);
                        return;
                    }
                }
            },

            removeAttachment() {
                if (this.attachmentPreviewUrl) {
                    URL.revokeObjectURL(this.attachmentPreviewUrl);
                }
                this.attachmentFile = null;
                this.attachmentPreviewUrl = null;
                if (this.$refs.attachmentInput) {
                    this.$refs.attachmentInput.value = '';
                }
            },

            // ===================== LIGHTBOX =====================

            openLightbox(url) {
                this.lightboxUrl = url;
                this.lightboxZoom = 1;
                this.lightboxPanX = 0;
                this.lightboxPanY = 0;
            },

            closeLightbox() {
                this.lightboxUrl = null;
                this.lightboxPanning = false;
            },

            lightboxZoomIn() {
                this.lightboxZoomTo(Math.min(this.lightboxZoom + 0.5, 5));
            },

            lightboxZoomOut() {
                this.lightboxZoomTo(Math.max(this.lightboxZoom - 0.5, 0.5));
            },

            lightboxZoomTo(level) {
                this.lightboxZoom = level;
                if (level <= 1) {
                    this.lightboxPanX = 0;
                    this.lightboxPanY = 0;
                }
            },

            lightboxZoomReset() {
                this.lightboxZoom = 1;
                this.lightboxPanX = 0;
                this.lightboxPanY = 0;
            },

            lightboxWheel(e) {
                const delta = e.deltaY > 0 ? -0.25 : 0.25;
                this.lightboxZoomTo(Math.max(0.5, Math.min(5, this.lightboxZoom + delta)));
            },

            lightboxStartPan(e) {
                if (this.lightboxZoom <= 1) return;
                this.lightboxPanning = true;
                const point = e.touches ? e.touches[0] : e;
                this._lbStartX = point.clientX;
                this._lbStartY = point.clientY;
                this._lbStartPanX = this.lightboxPanX;
                this._lbStartPanY = this.lightboxPanY;
            },

            lightboxMovePan(e) {
                if (!this.lightboxPanning) return;
                const point = e.touches ? e.touches[0] : e;
                const dx = (point.clientX - this._lbStartX) / this.lightboxZoom;
                const dy = (point.clientY - this._lbStartY) / this.lightboxZoom;
                this.lightboxPanX = this._lbStartPanX + dx;
                this.lightboxPanY = this._lbStartPanY + dy;
            },

            lightboxEndPan() {
                this.lightboxPanning = false;
            },

            // ===================== WEBRTC =====================

            getUserInfo(userId) {
                const all = [...this.familyUsers, ...this.communityUsers, ...this.publicUsers];
                return all.find(u => u.id === userId) || null;
            },

            get availableUsersForRoom() {
                const peerIds = Object.keys(this.peers).map(id => parseInt(id));
                const currentUserId = {{ Auth::id() }};
                return this.onlineUsers.filter(u =>
                    u.id !== currentUserId && !peerIds.includes(u.id)
                );
            },

            videoGridClass() {
                const count = Object.keys(this.peers).length;
                if (count <= 1) return 'grid-cols-1';
                if (count === 2) return 'grid-cols-2';
                return 'grid-cols-2 grid-rows-2';
            },

            getVideoConstraints() {
                const peerCount = Object.keys(this.peers).length + 1; // incluye local
                if (peerCount <= 2) return { width: { ideal: 640 }, height: { ideal: 480 } };
                if (peerCount === 3) return { width: { ideal: 480 }, height: { ideal: 360 } };
                return { width: { ideal: 320 }, height: { ideal: 240 } };
            },

            async initiateCall(mediaType) {
                if (this.callState !== 'idle' || !this.selectedUserId) return;

                this.callType = mediaType;
                this.callPeerId = this.selectedUserId;
                this.callPeerName = this.selectedUserName;
                this.callPeerPhoto = this.selectedUserPhoto;
                this.callState = 'calling';

                try {
                    const res = await fetch('{{ route("call.initiate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ callee_id: this.callPeerId, media_type: mediaType }),
                    });

                    if (!res.ok) {
                        let errorMsg = '{{ __("Error al iniciar llamada") }}';
                        try { const d = await res.json(); errorMsg = d.error || d.message || errorMsg; } catch (e) {}
                        alert(errorMsg);
                        this.resetCall();
                        return;
                    }
                    const data = await res.json();

                    this.roomId = data.room_id;
                    this.playRingtone('outgoing');

                    // Timeout 30s
                    this.callTimeoutHandle = setTimeout(() => {
                        if (this.callState === 'calling') {
                            this.endCall();
                        }
                    }, 30000);

                } catch (e) {
                    console.error('Error initiating call:', e);
                    this.resetCall();
                }
            },

            async acceptCall() {
                if (this.callState !== 'incoming') return;

                this.stopRingtone();
                this.callState = 'connecting';

                try {
                    const res = await fetch('{{ route("call.respond") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({ caller_id: this.callPeerId, response: 'accept' }),
                    });

                    if (!res.ok) {
                        let errorMsg = '{{ __("Error al aceptar llamada") }}';
                        try { const d = await res.json(); errorMsg = d.error || errorMsg; } catch (e) {}
                        alert(errorMsg);
                        this.resetCall();
                        return;
                    }

                    const data = await res.json();
                    if (data.room_id) this.roomId = data.room_id;

                    // Obtener media y preparar PeerConnection (callee side)
                    await this.getLocalMedia();
                    await this.setupPeerConnection(this.callPeerId, false);

                    // Acelerar polling para recibir offer/ICE candidates rapido
                    this.setSignalPollingSpeed(true);

                } catch (e) {
                    console.error('Error accepting call:', e);
                    this.resetCall();
                }
            },

            async rejectCall() {
                if (this.callState !== 'incoming') return;

                this.stopRingtone();

                try {
                    await fetch('{{ route("call.respond") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ caller_id: this.callPeerId, response: 'reject' }),
                    });
                } catch (e) {}

                this.resetCall();
            },

            async endCall() {
                this.stopRingtone();

                // Necesitamos un peer_id para el endpoint (el backend usa room_id para logica grupal)
                const peerIds = Object.keys(this.peers);
                // Usar el callPeerId original (el primer peer de la llamada) como referencia
                const refPeerId = this.callPeerId || (peerIds.length > 0 ? parseInt(peerIds[0]) : null);

                if (refPeerId) {
                    try {
                        await fetch('{{ route("call.end") }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({
                                peer_id: refPeerId,
                                room_id: this.roomId,
                            }),
                        });
                    } catch (e) {}
                }

                this.cleanupWebRTC();
                this.resetCall();
            },

            async getLocalMedia() {
                const constraints = {
                    audio: true,
                    video: this.callType === 'video' ? this.getVideoConstraints() : false,
                };

                try {
                    this.localStream = await navigator.mediaDevices.getUserMedia(constraints);

                    if (this.callType === 'video' && this.$refs.localVideo) {
                        this.$refs.localVideo.srcObject = this.localStream;
                    }
                } catch (e) {
                    console.error('Error getting user media:', e);
                    alert('{{ __("No se pudo acceder a la camara/microfono. Verifica los permisos.") }}');
                    this.endCall();
                }
            },

            /**
             * Crea una PeerConnection para un peer especifico.
             * Si isCaller=true, crea y envia offer.
             */
            async setupPeerConnection(peerId, isCaller) {
                peerId = parseInt(peerId);
                const peerIdStr = String(peerId);

                const config = {
                    iceServers: [
                        { urls: 'stun:stun.l.google.com:19302' },
                        { urls: 'stun:stun1.l.google.com:19302' },
                        { urls: 'stun:stun2.l.google.com:19302' },
                        { urls: 'stun:stun3.l.google.com:19302' },
                    ]
                };

                const pc = new RTCPeerConnection(config);
                const remoteStream = new MediaStream();

                // Obtener info del peer
                const peerInfo = this.getUserInfo(peerId);
                const peerName = peerInfo?.name || this.callPeerName || '{{ __("Usuario") }}';
                const peerPhoto = peerInfo?.photo || this.callPeerPhoto || null;

                // Inicializar peer entry
                this.peers[peerIdStr] = {
                    pc: pc,
                    remoteStream: remoteStream,
                    name: peerName,
                    photo: peerPhoto,
                    _pendingIce: [],
                    _hasRemoteDesc: false,
                };

                // Force reactivity
                this.peers = {...this.peers};

                console.log('[WebRTC] PeerConnection creado para peer', peerId, 'rol:', isCaller ? 'caller' : 'callee');

                // Agregar tracks locales
                if (this.localStream) {
                    this.localStream.getTracks().forEach(track => {
                        pc.addTrack(track, this.localStream);
                    });
                }

                // Recibir tracks remotos
                pc.ontrack = (event) => {
                    event.streams[0].getTracks().forEach(track => {
                        remoteStream.addTrack(track);
                    });
                    // Update the peer's remoteStream reference
                    if (this.peers[peerIdStr]) {
                        this.peers[peerIdStr].remoteStream = remoteStream;
                        this.peers = {...this.peers};
                    }
                };

                // ICE candidates — enviar al peer especifico
                pc.onicecandidate = async (event) => {
                    if (event.candidate) {
                        console.log('[WebRTC] ICE candidate local para peer', peerId);
                        await this.sendSignal('ice-candidate', JSON.stringify(event.candidate), peerId);
                    }
                };

                // ICE connection state
                pc.oniceconnectionstatechange = () => {
                    const state = pc.iceConnectionState;
                    console.log('[WebRTC] ICE connection state peer', peerId, ':', state);
                    if (state === 'connected' || state === 'completed') {
                        if (this.callState !== 'active') {
                            this.callState = 'active';
                            this.stopRingtone();
                            this.startCallTimer();
                        }
                        this.setSignalPollingSpeed(false);
                    } else if (state === 'failed') {
                        console.error('[WebRTC] ICE connection failed for peer', peerId);
                        this.removePeer(peerId);
                    }
                };

                // Connection state
                pc.onconnectionstatechange = () => {
                    const state = pc.connectionState;
                    console.log('[WebRTC] Connection state peer', peerId, ':', state);
                    if (state === 'connected') {
                        if (this.callState !== 'active') {
                            this.callState = 'active';
                            this.stopRingtone();
                            this.startCallTimer();
                        }
                        this.setSignalPollingSpeed(false);
                    } else if (state === 'disconnected' || state === 'failed' || state === 'closed') {
                        this.removePeer(peerId);
                    }
                };

                // Signaling state
                pc.onsignalingstatechange = () => {
                    console.log('[WebRTC] Signaling state peer', peerId, ':', pc.signalingState);
                };

                if (isCaller) {
                    const offer = await pc.createOffer();
                    await pc.setLocalDescription(offer);
                    console.log('[WebRTC] Offer creado y enviado a peer', peerId);
                    await this.sendSignal('offer', JSON.stringify(offer), peerId);
                }
            },

            /**
             * Elimina un peer y cierra su conexion.
             */
            removePeer(peerId) {
                const peerIdStr = String(peerId);
                const peer = this.peers[peerIdStr];
                if (peer) {
                    if (peer.pc) {
                        peer.pc.close();
                    }
                    delete this.peers[peerIdStr];
                    this.peers = {...this.peers};
                    console.log('[WebRTC] Peer removido:', peerId);
                }

                // Si no quedan peers, terminar llamada
                if (Object.keys(this.peers).length === 0 && this.callState === 'active') {
                    this.cleanupWebRTC();
                    this.resetCall();
                }
            },

            /**
             * Attach remoteStream a un elemento de video/audio.
             */
            attachRemoteStream(peerId, el) {
                const peerIdStr = String(peerId);
                const peer = this.peers[peerIdStr];
                if (peer && peer.remoteStream && el && el.srcObject !== peer.remoteStream) {
                    el.srcObject = peer.remoteStream;
                }
            },

            async processSignal(signal) {
                const senderId = signal.sent_by;
                const senderIdStr = String(senderId);

                // Si no hay peer para este sender y recibimos offer, crear uno
                if (!this.peers[senderIdStr] && signal.type === 'offer') {
                    console.log('[WebRTC] PeerConnection no existe para', senderId, ', creando para offer...');
                    if (!this.localStream) {
                        await this.getLocalMedia();
                    }
                    await this.setupPeerConnection(senderId, false);
                }

                const peer = this.peers[senderIdStr];
                if (!peer || !peer.pc) {
                    // Buffer ICE candidates si aun no hay peer
                    if (signal.type === 'ice-candidate') {
                        console.log('[WebRTC] Buffering ICE candidate (no peer aun) de', senderId);
                        if (!this._globalPendingIce) this._globalPendingIce = {};
                        if (!this._globalPendingIce[senderIdStr]) this._globalPendingIce[senderIdStr] = [];
                        this._globalPendingIce[senderIdStr].push(JSON.parse(signal.payload));
                    }
                    return;
                }

                try {
                    if (signal.type === 'offer') {
                        console.log('[WebRTC] Procesando offer de', senderId);
                        await peer.pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(signal.payload)));
                        peer._hasRemoteDesc = true;

                        // Crear y enviar answer
                        const answer = await peer.pc.createAnswer();
                        await peer.pc.setLocalDescription(answer);
                        console.log('[WebRTC] Answer creado y enviado a', senderId);
                        await this.sendSignal('answer', JSON.stringify(answer), senderId);

                        // Procesar ICE candidates pendientes
                        await this._drainPendingCandidates(senderId);

                    } else if (signal.type === 'answer') {
                        console.log('[WebRTC] Procesando answer de', senderId);
                        await peer.pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(signal.payload)));
                        peer._hasRemoteDesc = true;

                        // Procesar ICE candidates pendientes
                        await this._drainPendingCandidates(senderId);

                    } else if (signal.type === 'ice-candidate') {
                        const candidate = JSON.parse(signal.payload);
                        if (peer._hasRemoteDesc) {
                            console.log('[WebRTC] Agregando ICE candidate de', senderId);
                            await peer.pc.addIceCandidate(new RTCIceCandidate(candidate));
                        } else {
                            console.log('[WebRTC] Buffering ICE candidate (esperando remoteDescription) de', senderId);
                            peer._pendingIce.push(candidate);
                        }
                    }
                } catch (e) {
                    console.error('[WebRTC] Error processing signal from', senderId, ':', signal.type, e);
                }
            },

            async _drainPendingCandidates(peerId) {
                const peerIdStr = String(peerId);
                const peer = this.peers[peerIdStr];
                if (!peer) return;

                // Drain per-peer pending
                if (peer._pendingIce && peer._pendingIce.length > 0) {
                    console.log('[WebRTC] Procesando', peer._pendingIce.length, 'ICE candidates pendientes de', peerId);
                    const candidates = [...peer._pendingIce];
                    peer._pendingIce = [];
                    for (const candidate of candidates) {
                        try {
                            await peer.pc.addIceCandidate(new RTCIceCandidate(candidate));
                        } catch (e) {
                            console.warn('[WebRTC] Error agregando ICE candidate pendiente:', e);
                        }
                    }
                }

                // Drain global pending (from before peer was created)
                if (this._globalPendingIce && this._globalPendingIce[peerIdStr]) {
                    const globalCandidates = [...this._globalPendingIce[peerIdStr]];
                    delete this._globalPendingIce[peerIdStr];
                    console.log('[WebRTC] Procesando', globalCandidates.length, 'ICE candidates globales de', peerId);
                    for (const candidate of globalCandidates) {
                        try {
                            await peer.pc.addIceCandidate(new RTCIceCandidate(candidate));
                        } catch (e) {
                            console.warn('[WebRTC] Error agregando ICE candidate global:', e);
                        }
                    }
                }
            },

            async sendSignal(type, payload, targetId) {
                try {
                    await fetch('{{ route("call.signal") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            peer_id: targetId || this.callPeerId,
                            target_id: targetId || this.callPeerId,
                            room_id: this.roomId,
                            type: type,
                            payload: payload,
                        }),
                    });
                } catch (e) {
                    console.error('Error sending signal:', e);
                }
            },

            startSignalPolling() {
                this.signalPollInterval = setInterval(() => this.pollSignals(), 3000);
            },

            setSignalPollingSpeed(fast) {
                if (this.signalPollInterval) {
                    clearInterval(this.signalPollInterval);
                }
                const interval = fast ? 1000 : 3000;
                this.signalPollInterval = setInterval(() => this.pollSignals(), interval);
                // Inmediatamente hacer un poll
                if (fast) this.pollSignals();
            },

            async pollSignals() {
                try {
                    const res = await fetch('{{ route("call.poll") }}');
                    if (!res.ok) return;
                    const data = await res.json();
                    const signals = data.signals || [];

                    // Ordenar: offer/answer primero, luego ice-candidates
                    const sorted = signals.sort((a, b) => {
                        const priority = { 'call-request': 0, 'call-accept': 1, 'call-reject': 1, 'call-end': 1, 'room-invite': 0, 'room-accept': 1, 'room-leave': 1, 'offer': 2, 'answer': 2, 'ice-candidate': 3 };
                        return (priority[a.type] ?? 5) - (priority[b.type] ?? 5);
                    });

                    for (const signal of sorted) {
                        await this.handleSignal(signal);
                    }
                } catch (e) {}
            },

            async handleSignal(signal) {
                const currentUserId = {{ Auth::id() }};

                switch (signal.type) {
                    case 'call-request':
                        if (signal.callee_id === currentUserId && this.callState === 'idle') {
                            this.callState = 'incoming';
                            this.callType = signal.media_type;
                            this.callPeerId = signal.caller_id;
                            this.callPeerName = signal.caller_name || '{{ __("Usuario") }}';
                            this.roomId = signal.room_id;
                            // Buscar foto del caller
                            const callerInfo = this.getUserInfo(signal.caller_id);
                            this.callPeerPhoto = callerInfo ? callerInfo.photo : null;
                            this.playRingtone('incoming');
                        }
                        break;

                    case 'call-accept':
                        if (this.callState === 'calling') {
                            this.stopRingtone();
                            if (this.callTimeoutHandle) {
                                clearTimeout(this.callTimeoutHandle);
                                this.callTimeoutHandle = null;
                            }
                            // Caller: obtener media, crear peer connection, enviar offer
                            await this.getLocalMedia();
                            await this.setupPeerConnection(this.callPeerId, true);
                            // Acelerar polling para recibir answer/ICE rapido
                            this.setSignalPollingSpeed(true);
                        }
                        break;

                    case 'call-reject':
                        if (this.callState === 'calling') {
                            this.stopRingtone();
                            if (this.callTimeoutHandle) {
                                clearTimeout(this.callTimeoutHandle);
                            }
                            this.resetCall();
                        }
                        break;

                    case 'call-end':
                        if (this.callState !== 'idle') {
                            this.stopRingtone();
                            // En llamada grupal, solo remover ese peer
                            if (signal.sent_by && this.peers[String(signal.sent_by)]) {
                                this.removePeer(signal.sent_by);
                            } else {
                                this.cleanupWebRTC();
                                this.resetCall();
                            }
                        }
                        break;

                    case 'room-invite':
                        if (signal.target_id === currentUserId && (this.callState === 'idle')) {
                            this.callState = 'room-invite';
                            this.callType = signal.media_type;
                            this.roomInviterName = signal.sender_name || '{{ __("Usuario") }}';
                            this.roomInviteRoomId = signal.room_id;
                            this.roomInviteParticipants = signal.room_participants || [];
                            this.playRingtone('incoming');
                        }
                        break;

                    case 'room-accept':
                        // Alguien nuevo se unio al room — crear peer connection con ellos
                        if (this.callState === 'active' && signal.sent_by !== currentUserId) {
                            const newPeerId = signal.sent_by;
                            if (!this.peers[String(newPeerId)]) {
                                console.log('[WebRTC] Nuevo participante en room:', newPeerId, signal.sender_name);
                                // Nosotros somos "caller" para el nuevo
                                await this.setupPeerConnection(newPeerId, true);
                                // Actualizar nombre/foto si disponible
                                if (signal.sender_name && this.peers[String(newPeerId)]) {
                                    this.peers[String(newPeerId)].name = signal.sender_name;
                                    this.peers[String(newPeerId)].photo = signal.sender_photo || null;
                                    this.peers = {...this.peers};
                                }
                                this.setSignalPollingSpeed(true);
                            }
                        }
                        break;

                    case 'room-leave':
                        if (signal.sent_by && this.peers[String(signal.sent_by)]) {
                            this.removePeer(signal.sent_by);
                        }
                        break;

                    case 'offer':
                    case 'answer':
                    case 'ice-candidate':
                        if (this.callState !== 'idle' && this.callState !== 'room-invite') {
                            await this.processSignal(signal);
                        }
                        break;
                }
            },

            /**
             * Responder a invitacion de room grupal.
             */
            async respondToRoomInvite(accept) {
                this.stopRingtone();

                if (!accept) {
                    try {
                        await fetch('{{ route("call.room.respond") }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ room_id: this.roomInviteRoomId, response: 'reject' }),
                        });
                    } catch (e) {}
                    this.resetCall();
                    return;
                }

                // Aceptar
                try {
                    const res = await fetch('{{ route("call.room.respond") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ room_id: this.roomInviteRoomId, response: 'accept' }),
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        alert(data.error || '{{ __("Error al unirse a la llamada") }}');
                        this.resetCall();
                        return;
                    }

                    this.roomId = this.roomInviteRoomId;
                    this.callType = data.media_type || 'video';
                    this.callState = 'active';

                    // Obtener media
                    await this.getLocalMedia();

                    // Crear peer connections con cada participante existente
                    // Nosotros somos "callee" — esperamos offers de ellos (ellos recibirán room-accept)
                    // No necesitamos crear peer connections aqui — los existentes enviaran offers via room-accept handler
                    // Pero hacemos polling rapido
                    this.startCallTimer();
                    this.setSignalPollingSpeed(true);

                } catch (e) {
                    console.error('Error joining room:', e);
                    this.resetCall();
                }
            },

            /**
             * Agregar participante a la llamada activa.
             */
            async addParticipantToCall(userId) {
                if (!this.roomId) return;

                // Advertencia si ya hay 4+ participantes
                const currentCount = Object.keys(this.peers).length + 1;
                if (currentCount >= 4) {
                    if (!confirm('{{ __("Agregar mas de 4 participantes puede afectar la calidad. ¿Continuar?") }}')) {
                        return;
                    }
                }

                try {
                    const res = await fetch('{{ route("call.room.add") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ room_id: this.roomId, user_id: userId }),
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        alert(data.error || '{{ __("Error al agregar participante") }}');
                        return;
                    }

                    this.showAddParticipant = false;
                } catch (e) {
                    console.error('Error adding participant:', e);
                }
            },

            cleanupWebRTC() {
                // Cerrar local stream
                if (this.localStream) {
                    this.localStream.getTracks().forEach(t => t.stop());
                    this.localStream = null;
                }

                // Cerrar todas las peer connections
                for (const [peerId, peer] of Object.entries(this.peers)) {
                    if (peer.pc) {
                        peer.pc.close();
                    }
                }
                this.peers = {};
                this._globalPendingIce = {};

                if (this.$refs.localVideo) this.$refs.localVideo.srcObject = null;

                // Restaurar polling normal
                this.setSignalPollingSpeed(false);
            },

            resetCall() {
                this.callState = 'idle';
                this.callPeerId = null;
                this.callPeerName = '';
                this.callPeerPhoto = null;
                this.callDuration = 0;
                this.isMuted = false;
                this.isCameraOff = false;
                this.roomId = null;
                this.showAddParticipant = false;
                this.roomInviterName = '';
                this.roomInviteRoomId = null;
                this.roomInviteParticipants = [];

                if (this.callDurationInterval) {
                    clearInterval(this.callDurationInterval);
                    this.callDurationInterval = null;
                }
                if (this.callTimeoutHandle) {
                    clearTimeout(this.callTimeoutHandle);
                    this.callTimeoutHandle = null;
                }
            },

            startCallTimer() {
                if (this.callDurationInterval) return; // Ya esta corriendo
                this.callDuration = 0;
                this.callDurationInterval = setInterval(() => {
                    this.callDuration++;
                }, 1000);
            },

            formatDuration(seconds) {
                const m = Math.floor(seconds / 60).toString().padStart(2, '0');
                const s = (seconds % 60).toString().padStart(2, '0');
                return m + ':' + s;
            },

            toggleMute() {
                this.isMuted = !this.isMuted;
                if (this.localStream) {
                    this.localStream.getAudioTracks().forEach(t => { t.enabled = !this.isMuted; });
                }
            },

            toggleCamera() {
                this.isCameraOff = !this.isCameraOff;
                if (this.localStream) {
                    this.localStream.getVideoTracks().forEach(t => { t.enabled = !this.isCameraOff; });
                }
            },

            // ===================== RINGTONE (Web Audio API) =====================

            playRingtone(type) {
                this.stopRingtone();
                if (typeof window.ChatNotificationSound === 'undefined') return;

                const ctx = window.ChatNotificationSound.getContext();
                if (!ctx) return;
                if (ctx.state === 'suspended') ctx.resume();

                const playTone = () => {
                    if (this.callState !== 'calling' && this.callState !== 'incoming' && this.callState !== 'room-invite') return;

                    try {
                        const t = ctx.currentTime;
                        const gain = ctx.createGain();
                        gain.gain.setValueAtTime(0.3, t);
                        gain.gain.exponentialRampToValueAtTime(0.01, t + 0.8);
                        gain.connect(ctx.destination);

                        if (type === 'incoming') {
                            // Tono entrante: 2 pulsos rapidos
                            const o1 = ctx.createOscillator();
                            o1.type = 'sine';
                            o1.frequency.setValueAtTime(880, t);
                            o1.connect(gain);
                            o1.start(t);
                            o1.stop(t + 0.15);
                            this._ringtoneOscillators.push(o1);

                            const g2 = ctx.createGain();
                            g2.gain.setValueAtTime(0.3, t + 0.2);
                            g2.gain.exponentialRampToValueAtTime(0.01, t + 0.8);
                            g2.connect(ctx.destination);

                            const o2 = ctx.createOscillator();
                            o2.type = 'sine';
                            o2.frequency.setValueAtTime(880, t + 0.2);
                            o2.connect(g2);
                            o2.start(t + 0.2);
                            o2.stop(t + 0.35);
                            this._ringtoneOscillators.push(o2);
                        } else {
                            // Tono saliente: tono largo suave
                            const o1 = ctx.createOscillator();
                            o1.type = 'sine';
                            o1.frequency.setValueAtTime(440, t);
                            o1.connect(gain);
                            o1.start(t);
                            o1.stop(t + 0.8);
                            this._ringtoneOscillators.push(o1);
                        }
                    } catch (e) {}
                };

                playTone();
                this._ringtoneInterval = setInterval(playTone, 2000);
            },

            stopRingtone() {
                if (this._ringtoneInterval) {
                    clearInterval(this._ringtoneInterval);
                    this._ringtoneInterval = null;
                }
                this._ringtoneOscillators.forEach(o => {
                    try { o.stop(); } catch (e) {}
                });
                this._ringtoneOscillators = [];
            },

            destroy() {
                if (this.pollInterval) clearInterval(this.pollInterval);
                if (this.messagePollInterval) clearInterval(this.messagePollInterval);
                if (this.signalPollInterval) clearInterval(this.signalPollInterval);
                this.cleanupWebRTC();
                this.stopRingtone();
            }
        };
    }
    </script>
    @endpush
</x-app-layout>
