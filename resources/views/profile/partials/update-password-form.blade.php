<section>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password" class="form-label">
                <i class="fas fa-key me-2"></i>{{ __('Current Password') }}
            </label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-input" autocomplete="current-password" />
            @if($errors->updatePassword->get('current_password'))
                <p class="text-red-500 text-sm mt-2">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label for="update_password_password" class="form-label">
                <i class="fas fa-lock me-2"></i>{{ __('New Password') }}
            </label>
            <input id="update_password_password" name="password" type="password" class="form-input" autocomplete="new-password" />
            @if($errors->updatePassword->get('password'))
                <p class="text-red-500 text-sm mt-2">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation" class="form-label">
                <i class="fas fa-lock me-2"></i>{{ __('Confirm Password') }}
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" />
            @if($errors->updatePassword->get('password_confirmation'))
                <p class="text-red-500 text-sm mt-2">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary-custom">
                <i class="fas fa-save"></i>
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <span class="success-message">
                    <i class="fas fa-check-circle me-2"></i>{{ __('Saved.') }}
                </span>
            @endif
        </div>
    </form>
</section>
