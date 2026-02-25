<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="text-left">
        @csrf

        <!-- Section: Informations personnelles -->
        <div class="mb-5">
            <div class="flex items-center gap-2 mb-3">
                <div class="flex items-center justify-center w-7 h-7 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700">Informations personnelles</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Nom -->
                <div>
                    <x-input-label for="name" :value="('Nom')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <x-text-input id="name" name="name" type="text" class="block w-full pl-9" :value="old('name')" required autofocus placeholder="Votre nom" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Prénom -->
                <div>
                    <x-input-label for="firstname" :value="('Prénom')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <x-text-input id="firstname" name="firstname" type="text" class="block w-full pl-9" :value="old('firstname')" required placeholder="Votre prénom" />
                    </div>
                    <x-input-error :messages="$errors->get('firstname')" class="mt-1" />
                </div>

                <!-- Email -->
                <div class="sm:col-span-2">
                    <x-input-label for="email" :value="('Adresse email')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <x-text-input id="email" name="email" type="email" class="block w-full pl-9" :value="old('email')" required placeholder="votre@email.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-100 my-4"></div>

        <!-- Section: Formation -->
        <div class="mb-5">
            <div class="flex items-center gap-2 mb-3">
                <div class="flex items-center justify-center w-7 h-7 rounded-full bg-green-100 text-green-600">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700">Formation</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Filière -->
                <div>
                    <x-input-label for="filiere" :value="('Filière')" />
                    <select id="filiere" name="filiere" class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2.5 transition-colors" required>
                        <option value="" disabled selected>Choisir...</option>
                        <option value="genie-electrique" @selected(old('filiere') == 'genie-electrique')>Génie électrique</option>
                        <option value="genie-civil" @selected(old('filiere') == 'genie-civil')>Génie civil</option>
                    </select>
                    <x-input-error :messages="$errors->get('filiere')" class="mt-1" />
                </div>

                <!-- Année -->
                <div>
                    <x-input-label for="year" :value="('Année')" />
                    <select id="year" name="year" class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2.5 transition-colors" required>
                        <option value="" disabled selected>Choisir...</option>
                        <option value="1" @selected(old('year') == '1')>1ère Année</option>
                        <option value="2" @selected(old('year') == '2')>2ème Année</option>
                        <option value="3" @selected(old('year') == '3')>3ème Année</option>
                    </select>
                    <x-input-error :messages="$errors->get('year')" class="mt-1" />
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-100 my-4"></div>

        <!-- Section: Sécurité -->
        <div class="mb-5">
            <div class="flex items-center gap-2 mb-3">
                <div class="flex items-center justify-center w-7 h-7 rounded-full bg-amber-100 text-amber-600">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700">Sécurité</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Mot de passe -->
                <div>
                    <x-input-label for="password" :value="('Mot de passe')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </div>
                        <x-text-input id="password" name="password" type="password" class="block w-full pl-9" required placeholder="Min. 8 caractères" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Confirmation mot de passe -->
                <div>
                    <x-input-label for="password_confirmation" :value="('Confirmer')" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block w-full pl-9" required placeholder="Confirmer le mot de passe" />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>
            </div>
        </div>

        <!-- Submit button -->
        <div class="mt-6">
            <x-primary-button class="w-full justify-center py-3 text-sm">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
                {{ __('S\'inscrire') }}
            </x-primary-button>
        </div>

        <!-- Divider -->
        <div class="relative mt-5 mb-3">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-3 text-gray-500" style="background: rgba(255,255,255,0.95);">Déjà inscrit ?</span>
            </div>
        </div>

        <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-blue-600 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-all duration-200">
            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
            {{ __('Se connecter') }}
        </a>
    </form>
</x-guest-layout>
