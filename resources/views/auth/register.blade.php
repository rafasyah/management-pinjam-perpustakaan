    <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Role')" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-1">
                <div class="role-card border border-gray-300/50 dark:border-gray-700/50 rounded-lg p-4 cursor-pointer hover:bg-gray-50/80 dark:hover:bg-gray-800/80 transition-all duration-200 backdrop-blur-sm {{ old('role') == 'siswa' ? 'bg-indigo-50/80 dark:bg-indigo-900/80 border-indigo-300/50 dark:border-indigo-600/50 selected' : '' }}" onclick="selectRole('siswa')">
                    <input type="radio" id="role_siswa" name="role" value="siswa" class="hidden" {{ old('role') == 'siswa' ? 'checked' : '' }} required>
                    <div class="flex items-center justify-between">
                        <div>
                            <label for="role_siswa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Siswa') }}</label>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">For students who can borrow books from the library.</p>
                        </div>
                        <span class="checkmark text-indigo-600 text-lg {{ old('role') == 'siswa' ? 'opacity-100' : 'opacity-0' }}">✓</span>
                    </div>
                </div>
                <div class="role-card border border-gray-300/50 dark:border-gray-700/50 rounded-lg p-4 cursor-pointer hover:bg-gray-50/80 dark:hover:bg-gray-800/80 transition-all duration-200 backdrop-blur-sm {{ old('role') == 'admin' ? 'bg-indigo-50/80 dark:bg-indigo-900/80 border-indigo-300/50 dark:border-indigo-600/50 selected' : '' }}" onclick="selectRole('admin')">
                    <input type="radio" id="role_admin" name="role" value="admin" class="hidden" {{ old('role') == 'admin' ? 'checked' : '' }}>
                    <div class="flex items-center justify-between">
                        <div>
                            <label for="role_admin" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Admin') }}</label>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">For administrators who manage the library system.</p>
                        </div>
                        <span class="checkmark text-indigo-600 text-lg {{ old('role') == 'admin' ? 'opacity-100' : 'opacity-0' }}">✓</span>
                    </div>
                </div>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <script>
            function selectRole(role) {
                document.getElementById('role_' + role).checked = true;
                document.querySelectorAll('.role-card').forEach(card => {
                    card.classList.remove('selected', 'bg-indigo-50', 'dark:bg-indigo-900', 'border-indigo-300', 'dark:border-indigo-600');
                    card.querySelector('.checkmark').classList.remove('opacity-100');
                    card.querySelector('.checkmark').classList.add('opacity-0');
                });
                event.currentTarget.classList.add('selected', 'bg-indigo-50', 'dark:bg-indigo-900', 'border-indigo-300', 'dark:border-indigo-600');
                event.currentTarget.querySelector('.checkmark').classList.remove('opacity-0');
                event.currentTarget.querySelector('.checkmark').classList.add('opacity-100');
            }
        </script>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>


        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
