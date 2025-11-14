<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <style>
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .profile-card-header {
            background: linear-gradient(135deg, #715A5A, #8b7070);
            color: white;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .profile-card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 15s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .profile-card-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-card-header p {
            opacity: 1;
            font-size: 1rem;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }

        .profile-card-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 700;
            color: #262626;
            margin-bottom: 0.75rem;
            font-size: 1rem;
            letter-spacing: -0.01em;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #d4d4d4;
            border-radius: 12px;
            font-size: 1.0625rem;
            transition: all 0.3s ease;
            background: white;
            color: #171717;
            font-weight: 500;
        }

        .form-input:focus {
            outline: none;
            border-color: #715A5A;
            background: white;
            box-shadow: 0 0 0 4px rgba(113, 90, 90, 0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #715A5A, #5d4a4a);
            color: white;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.0625rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #5d4a4a, #8b7070);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(113, 90, 90, 0.4);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.0625rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-danger-custom:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .success-message {
            background: #10b981;
            color: white;
            padding: 0.875rem 1.25rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            display: inline-block;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .danger-zone {
            border: 2px dashed #ef4444;
            border-radius: 16px;
            padding: 1.75rem;
            background: rgba(239, 68, 68, 0.05);
        }

        .danger-zone p {
            font-size: 1rem;
            color: #525252;
            font-weight: 500;
            line-height: 1.6;
        }

        .icon-wrapper {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .text-red-500 {
            color: #ef4444;
            font-weight: 600;
            font-size: 0.9375rem;
        }

        .form-input::placeholder {
            color: #a3a3a3;
            font-weight: 400;
        }
    </style>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Information Card -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="icon-wrapper">
                        <i class="fas fa-user"></i>
                    </div>
                    <h2>{{ __('Profile Information') }}</h2>
                    <p>{{ __("Update your account's profile information and email address.") }}</p>
                </div>
                <div class="profile-card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="icon-wrapper">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h2>{{ __('Update Password') }}</h2>
                    <p>{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
                </div>
                <div class="profile-card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="profile-card">
                <div class="profile-card-header" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <div class="icon-wrapper">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2>{{ __('Delete Account') }}</h2>
                    <p>{{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}</p>
                </div>
                <div class="profile-card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
