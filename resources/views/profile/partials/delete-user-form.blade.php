<section>
    <div class="danger-zone">
        <p class="text-sm text-gray-700 mb-4">
            {{ __('Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>

        <button
            type="button"
            class="btn-danger-custom"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            <i class="fas fa-trash-alt"></i>
            {{ __('Delete Account') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    {{ __('Are you sure?') }}
                </h2>
                <p class="text-sm text-gray-600">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm.') }}
                </p>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>{{ __('Password') }}
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-input"
                    placeholder="{{ __('Enter your password') }}"
                />
                @if($errors->userDeletion->get('password'))
                    <p class="text-red-500 text-sm mt-2">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button
                    type="button"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                    x-on:click="$dispatch('close')"
                >
                    <i class="fas fa-times me-2"></i>{{ __('Cancel') }}
                </button>

                <button type="submit" class="btn-danger-custom">
                    <i class="fas fa-trash-alt"></i>
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
