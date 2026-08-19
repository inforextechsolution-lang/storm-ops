@extends('layouts.guest', ['title' => 'Reset password'])

@section('content')
<p class="muted" style="margin-top:0">Enter your work email and we'll send a secure reset link.</p>
<form method="post" action="{{ route('password.email') }}">
  @csrf
  <div class="field">
    <label for="email">Work email</label>
    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div class="error">{{ $message }}</div> @enderror
  </div>
  <button class="btn btn-primary" style="width:100%;justify-content:center">Send reset link</button>
  <p class="faint" style="text-align:center"><a href="{{ route('login') }}">← Back to sign in</a></p>
</form>
@endsection
