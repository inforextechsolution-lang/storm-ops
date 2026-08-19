@extends('layouts.app', ['title'=>'New Adjuster'])

@section('content')
<div class="card" style="max-width:560px">
  <h3 style="margin:0 0 10px">New adjuster</h3>
  <form method="post" action="{{ route('adjusters.store') }}">
    @csrf
    <div class="field"><label>Name *</label><input class="input" name="name" required></div>
    <div class="field"><label>Carrier</label><input class="input" name="carrier" placeholder="State Farm, GEICO…"></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <div class="field"><label>Email</label><input class="input" name="email" type="email"></div>
      <div class="field"><label>Phone</label><input class="input" name="phone"></div>
    </div>
    <div class="field"><label>Notes</label><textarea class="input" name="notes" rows="2"></textarea></div>
    <div style="margin-top:12px;display:flex;gap:8px"><button class="btn">Save adjuster</button><a class="btn btn-ghost" href="{{ route('adjusters.index') }}">Cancel</a></div>
  </form>
</div>
@endsection
