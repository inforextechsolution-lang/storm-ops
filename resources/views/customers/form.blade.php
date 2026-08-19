@extends('layouts.app', ['title' => 'Edit Customer'])

@section('content')
<div class="card" style="max-width:720px">
  <form method="post" action="{{ route('customers.update', $customer) }}">
    @csrf @method('put')
    <div class="form-grid">
      <div class="field"><label>First name *</label><input class="input" name="first_name" value="{{ old('first_name', $customer->first_name) }}" required></div>
      <div class="field"><label>Last name</label><input class="input" name="last_name" value="{{ old('last_name', $customer->last_name) }}"></div>
      <div class="field"><label>Phone</label><input class="input" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}"></div>
      <div class="field"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email', $customer->email) }}"></div>
      <div class="field" style="grid-column:1/-1"><label>Address</label><input class="input" name="address" value="{{ old('address', $customer->address) }}"></div>
      <div class="field" style="grid-column:1/-1"><label>Notes</label><textarea class="input" name="notes">{{ old('notes', $customer->notes) }}</textarea></div>
    </div>
    <div style="display:flex;gap:10px">
      <button class="btn btn-primary">Save customer</button>
      <a class="btn btn-ghost" href="{{ route('customers.show', $customer) }}">Cancel</a>
    </div>
  </form>
</div>
@endsection
