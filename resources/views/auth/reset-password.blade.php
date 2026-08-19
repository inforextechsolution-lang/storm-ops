@extends('layouts.guest', ['title' => 'Choose a new password'])

@section('content')
<form method="post" action="{{ route('password.update') }}">
  @csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <div class="field">
    <label for="email">Work email</label>
    <input class="input" id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror
  </div>
  <div class="field">
    <label for="password">New password</label>
    <input class="input" id="password" name="password" type="password" required autocomplete="new-password">
    @error('password') <div class="error">{{ $message }}</div> @enderror
  </div>
  <div class="field">
    <label for="password_confirmation">Confirm new password</label>
    <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
  </div>
  <button class="btn btn-primary" style="width:100%;justify-content:center">Set new password</button>
</form>
@endsection
