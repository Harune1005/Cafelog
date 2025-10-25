@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="row justify-content-center">
  <div class="col-8">
    <form action="{{ route('profile.update') }}" method="post" class="bg-white shadow rounded-3 p-5" enctype="multipart/form-data">
      @csrf
      @method('PATCH')

      <h2 class="h3 mb-3 fw-light text-muted">Update Profile</h2>

      {{-- Avatar --}}
      <div class="row mb-3">
        <div class="col-4">
          @if($user->avatar)
            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="img-thumbnail rounded-circle d-block mx-auto avatar-lg">
          @else
            <img src="{{ asset('images/default-avatar.png') }}" alt="default avatar" class="img-thumbnail rounded-circle d-block mx-auto avatar-lg">
          @endif
        </div>
        <div class="col-auto align-self-end">
          <input type="file" name="avatar" id="avatar" class="form-control form-control-sm mt-1" aria-describedby="avatar-info">
          <div id="avatar-info" class="form-text">
            Acceptable formats: jpeg, jpg, png, gif only
          </div>
          {{-- Error --}}
          @error('avatar') <p class="text-danger small">{{ $message }}</p> @enderror
        </div>
      </div>

      {{-- Email --}}
      <div class="mb-3">
        <label for="email" class="form-label fw-bold">E-mail Address</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}">
        @error('email') <p class="text-danger small">{{ $message }}</p> @enderror
      </div>

      {{-- Introduction --}}
      <div class="mb-3">
        <label for="introduction" class="form-label fw-bold">Introduction</label>
        <textarea name="introduction" id="introduction" rows="5" class="form-control" placeholder="Describe yourself">{{ old('introduction', $user->introduction) }}</textarea>
        @error('introduction') <p class="text-danger small">{{ $message }}</p> @enderror
      </div>

      {{-- Password Update --}}
      <h2 class="h3 mb-3 fw-light text-muted mt-5">Update Password</h2>

      <div class="mb-3">
        <label for="current_password" class="form-label fw-bold">Current Password</label>
        <input type="password" name="current_password" id="current_password" class="form-control">
        @error('current_password') <p class="text-danger small">{{ $message }}</p> @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label fw-bold">New Password</label>
        <input type="password" name="password" id="password" class="form-control">
        @error('password') <p class="text-danger small">{{ $message }}</p> @enderror
      </div>

      <div class="mb-3">
        <label for="password_confirmation" class="form-label fw-bold">Confirm New Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
      </div>

      {{-- Submit Button --}}
      <div class="text-end">
        <button type="submit" class="btn btn-warning px-5">Save</button>
      </div>
    </form>
  </div>
</div>
@endsection
