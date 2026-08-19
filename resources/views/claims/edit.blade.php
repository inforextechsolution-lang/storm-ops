@extends('layouts.app', ['title' => 'Edit claim'])

@section('content')
<div class="card" style="max-width:760px">
  <h3 style="margin-top:0">✏️ Edit claim — {{ $claim->insurer }}</h3>
  <form method="post" action="{{ route('claims.update', $claim) }}">@csrf @method('PUT')
    <div class="grid2">
      <div class="field"><label>Insurer *</label><input class="input" name="insurer" value="{{ old('insurer', $claim->insurer) }}" required></div>
      <div class="field"><label>Claim #</label><input class="input" name="claim_number" value="{{ old('claim_number', $claim->claim_number) }}"></div>
      <div class="field"><label>Adjuster</label><input class="input" name="adjuster_name" value="{{ old('adjuster_name', $claim->adjuster_name) }}"></div>
      <div class="field"><label>Adjuster phone</label><input class="input" name="adjuster_phone" value="{{ old('adjuster_phone', $claim->adjuster_phone) }}"></div>
      <div class="field"><label>Adjuster email</label><input class="input" type="email" name="adjuster_email" value="{{ old('adjuster_email', $claim->adjuster_email) }}"></div>
      <div class="field"><label>Deductible $</label><input class="input" type="number" step="0.01" min="0" name="deductible" value="{{ old('deductible', $claim->deductible) }}"></div>
      <div class="field"><label>Approved $</label><input class="input" type="number" step="0.01" min="0" name="approved_amount" value="{{ old('approved_amount', $claim->approved_amount) }}"></div>
    </div>
    <div class="field"><label>Notes</label><textarea class="input" name="notes" style="min-height:80px">{{ old('notes', $claim->notes) }}</textarea></div>
    <button class="btn">Save</button>
    <a class="btn btn-ghost" href="{{ route('claims.show', $claim) }}">Cancel</a>
  </form>
</div>
@endsection
