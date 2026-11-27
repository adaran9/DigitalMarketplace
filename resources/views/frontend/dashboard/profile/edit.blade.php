@extends('frontend.dashboard.layouts.master')

@section('title', __('Settings'))

@section('content')
    <div class="row gy-4">
        <div class="col-xl-7">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="dash-card dash-form">
                @csrf
                @method('PATCH')
                <h5 class="mb-4">{{ __('Profile information') }}</h5>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ $user->avatarUrl() }}" alt="" class="avatar-lg" id="avatar-preview">
                    <div>
                        <label for="avatar" class="btn btn-outline-light btn-sm mb-1">{{ __('Change photo') }}</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="d-none"
                            onchange="if(this.files[0]) document.getElementById('avatar-preview').src = window.URL.createObjectURL(this.files[0])">
                        <small class="d-block text-body">JPG, PNG, WEBP · max 2 MB</small>
                        @error('avatar')<small class="text-danger d-block">{{ $message }}</small>@enderror
                    </div>
                </div>

                <div class="row g-3">
                    @foreach ([['name', __('Name'), 'text', true], ['email', __('Email'), 'email', true], ['country', __('Country'), 'text', false], ['city', __('City'), 'text', false]] as [$field, $label, $type, $required])
                        <div class="col-sm-6">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $user->$field) }}" class="common-input" @if ($required) required @endif>
                            @error($field)<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label" for="address">{{ __('Address') }}</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}" class="common-input">
                        @error('address')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-main mt-4">{{ __('Save changes') }}</button>
            </form>
        </div>

        <div class="col-xl-5">
            <form method="POST" action="{{ route('password.update') }}" class="dash-card dash-form">
                @csrf
                @method('PUT')
                <h5 class="mb-4">{{ __('Change password') }}</h5>
                @foreach ([['current_password', __('Current password')], ['password', __('New password')], ['password_confirmation', __('Confirm new password')]] as [$field, $label])
                    <div class="mb-3">
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input type="password" id="{{ $field }}" name="{{ $field }}" class="common-input" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required>
                        @error($field, 'updatePassword')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                @endforeach
                <button type="submit" class="btn btn-main">{{ __('Update password') }}</button>
            </form>
        </div>
    </div>
@endsection
