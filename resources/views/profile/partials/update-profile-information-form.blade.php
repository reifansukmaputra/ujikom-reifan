<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name" class="form-label">
                <i class="fas fa-user me-2"></i>{{ __('Name') }}
            </label>
            <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @if($errors->get('name'))
                <p class="text-red-500 text-sm mt-2">{{ $errors->first('name') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2"></i>{{ __('Email') }}
            </label>
            <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @if($errors->get('email'))
                <p class="text-red-500 text-sm mt-2">{{ $errors->first('email') }}</p>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline text-yellow-600 hover:text-yellow-900 ml-2">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-green-600">
                            <i class="fas fa-check-circle me-2"></i>{{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary-custom">
                <i class="fas fa-save"></i>
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <span class="success-message">
                    <i class="fas fa-check-circle me-2"></i>{{ __('Saved.') }}
                </span>
            @endif
        </div>
    </form>
</section>
