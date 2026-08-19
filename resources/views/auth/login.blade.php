@extends('layouts.guest', ['title' => 'Sign in'])

@section('content')
<form method="post" action="{{ route('login') }}">
  @csrf
  <div class="field">
    <label for="email">Work email</label>
    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    @error('email') <div class="error">{{ $message }}</div> @enderror
  </div>
  <div class="field">
    <label for="password">Password</label>
    <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
  </div>
  <div class="field" style="display:flex;justify-content:space-between;align-items:center">
    <label class="check"><input type="checkbox" name="remember"> <span class="muted">Keep me signed in</span></label>
    <a href="{{ route('password.request') }}">Forgot password?</a>
  </div>
  <button class="btn btn-primary" style="width:100%;justify-content:center">⚡ Sign in to Storm-Ops</button>
  <p class="faint" style="text-align:center;margin:14px 0 0">Accounts are created by your company admin.<br>No self sign-up — this is your team's private system.</p>
</form>
@endsection
