@extends('layouts.app', ['title' => 'File claim'])

@section('content')
<div class="card" style="max-width:760px">
  <h3 style="margin-top:0">🛡️ File a claim</h3>
  <form method="post" action="{{ route('claims.store') }}">@csrf
    <div class="grid2">
      <div class="field">
        <label>Customer *</label>
        <select class="input" name="customer_id" required>
          <option value="">Choose…</option>
          @foreach ($customers as $cu)
            <option value="{{ $cu->id }}" @selected((string) old('customer_id', $presetCustomer) === (string) $cu->id)>{{ $cu->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>Insurer *</label>
        <input class="input" name="insurer" value="{{ old('insurer') }}" required placeholder="State Farm, Allstate…">
      </div>
      <div class="field">
        <label>Vehicle</label>
        <select class="input" name="vehicle_id">
          <option value="">—</option>
          @foreach ($vehicles->groupBy('customer_id') as $custId => $vs)
            <optgroup label="{{ $vs->first()->customer->name }}">
              @foreach ($vs as $v)<option value="{{ $v->id }}" @selected((string) old('vehicle_id') === (string) $v->id)>{{ $v->year }} {{ $v->make }} {{ $v->model }}</option>@endforeach
            </optgroup>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>Repair order</label>
        <select class="input" name="repair_order_id">
          <option value="">—</option>
          @foreach ($repairs as $r)
            <option value="{{ $r->id }}" @selected((string) old('repair_order_id', $presetRo) === (string) $r->id)>{{ $r->ro_no }} — {{ $r->customer->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field"><label>Claim #</label><input class="input" name="claim_number" value="{{ old('claim_number') }}"></div>
      <div class="field"><label>Policy #</label><input class="input" name="policy_number" value="{{ old('policy_number') }}"></div>
      <div class="field"><label>Loss date</label><input class="input" type="date" name="loss_date" value="{{ old('loss_date') }}"></div>
      <div class="field"><label>Loss location</label><input class="input" name="loss_location" value="{{ old('loss_location') }}" placeholder="City, lot, address"></div>
      <div class="field"><label>Inspection date</label><input class="input" type="date" name="inspection_date" value="{{ old('inspection_date') }}"></div>
      <div class="field"><label>Priority</label><select class="input" name="priority"><option value="normal">Normal</option><option value="low">Low</option><option value="high">High</option><option value="urgent">Urgent</option></select></div>
      <div class="field"><label>Storm</label><select class="input" name="storm_id"><option value="">—</option>@foreach($storms as $st)<option value="{{ $st->id }}">{{ $st->name }}</option>@endforeach</select></div>
      <div class="field"><label>Adjuster (reusable)</label><select class="input" name="adjuster_id"><option value="">— pick adjuster —</option>@foreach($adjusters as $adj)<option value="{{ $adj->id }}">{{ $adj->name }} — {{ $adj->carrier }}</option>@endforeach</select></div>
      <div class="field"><label>Adjuster name (fallback)</label><input class="input" name="adjuster_name" value="{{ old('adjuster_name') }}"></div>
      <div class="field"><label>Adjuster phone</label><input class="input" name="adjuster_phone" value="{{ old('adjuster_phone') }}"></div>
      <div class="field"><label>Adjuster email</label><input class="input" type="email" name="adjuster_email" value="{{ old('adjuster_email') }}"></div>
      <div class="field"><label>Deductible $</label><input class="input" type="number" step="0.01" min="0" name="deductible" value="{{ old('deductible') }}"></div>
      <div class="field"><label>Approved $ (if known)</label><input class="input" type="number" step="0.01" min="0" name="approved_amount" value="{{ old('approved_amount') }}"></div>
    </div>
    <div class="faint" style="font-size:11px;margin:6px 0">All fields company-scoped. Adjuster reusable contact links to claim; timeline tracks every change.</div>
    <div class="field"><label>Notes</label><textarea class="input" name="notes" style="min-height:80px">{{ old('notes') }}</textarea></div>
    <button class="btn">File claim</button>
    <a class="btn btn-ghost" href="{{ route('claims.index') }}">Cancel</a>
  </form>
</div>
@endsection
