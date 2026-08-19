@extends('layouts.app', ['title'=>'Edit Adjuster'])

@section('content')
<div class="card" style="max-width:560px">
  <h3 style="margin:0 0 10px">Edit {{ $adjuster->name }}</h3>
  <form method="post" action="{{ route('adjusters.update',$adjuster) }}">
    @csrf @method('PUT')
    <div class="field"><label>Name *</label><input class="input" name="name" value="{{ $adjuster->name }}" required></div>
    <div class="field"><label>Carrier</label><input class="input" name="carrier" value="{{ $adjuster->carrier }}"></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <div class="field"><label>Email</label><input class="input" name="email" type="email" value="{{ $adjuster->email }}"></div>
      <div class="field"><label>Phone</label><input class="input" name="phone" value="{{ $adjuster->phone }}"></div>
    </div>
    <div class="field"><label>Notes</label><textarea class="input" name="notes" rows="2">{{ $adjuster->notes }}</textarea></div>
    <div style="margin-top:12px;display:flex;gap:8px"><button class="btn">Save</button><a class="btn btn-ghost" href="{{ route('adjusters.index') }}">Cancel</a></div>
  </form>
  <form method="post" action="{{ route('adjusters.destroy',$adjuster) }}" style="margin-top:12px" onsubmit="return confirm('Delete adjuster?')">
    @csrf @method('DELETE')
    <button class="btn btn-ghost" style="color:#ef4444;border-color:#fecaca">Delete</button>
  </form>
</div>
@endsection
