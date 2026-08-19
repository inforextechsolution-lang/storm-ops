@extends('layouts.app', ['title' => 'New form'])

@section('content')
<div class="card" style="max-width:760px">
  @if ($preset['type'])
    <p class="muted" style="margin-top:0">Issuing a form against the <b>{{ str_replace('_', ' ', $preset['type']) }}</b> you came from — the right entity is preselected below.</p>
  @endif
  <form method="post" action="{{ route('documents.store') }}">
    @csrf
    <div class="field">
      <label>Template <span class="faint">(newest live version of each is used)</span></label>
      <select class="input" name="template_key" required>
        @foreach ($templates as $tpl)
          <option value="{{ $tpl->key }}" @selected(old('template_key') === $tpl->key)>
            {{ $tpl->name }} — v{{ $tpl->version }} {{ $tpl->requires_signature ? '✍️' : '' }}
          </option>
        @endforeach
      </select>
      @error('template_key')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
      <label>Attach to the lifecycle</label>
      <select class="input" name="attach_to" required>
        @foreach (['repair_order' => '🔧 Repair Order (carries customer + vehicle automatically)', 'customer' => '👤 Customer profile', 'vehicle' => '🚗 Vehicle file'] as $k => $lbl)
          <option value="{{ $k }}" @selected((string) old('attach_to', $preset['type']) === $k)>{{ $lbl }}</option>
        @endforeach
      </select>
      @error('attach_to')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="form-grid">
      <div class="field">
        <label>…repair order</label>
        <select class="input" name="repair_order_id">
          <option value="">— choose —</option>
          @foreach ($orders as $ro)
            <option value="{{ $ro->id }}" @selected($preset['type'] === 'repair_order' && $preset['id'] === $ro->id || (string) old('repair_order_id') === (string) $ro->id)>{{ $ro->ro_no }} — {{ $ro->customer->name }} ({{ $ro->vehicle->label }})</option>
          @endforeach
        </select>
        @error('repair_order_id')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label>…customer</label>
        <select class="input" name="customer_id">
          <option value="">— choose —</option>
          @foreach ($customers as $c)
            <option value="{{ $c->id }}" @selected($preset['type'] === 'customer' && $preset['id'] === $c->id || (string) old('customer_id') === (string) $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
        @error('customer_id')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label>…vehicle</label>
        <select class="input" name="vehicle_id">
          <option value="">— choose —</option>
          @foreach ($vehicles as $v)
            <option value="{{ $v->id }}" @selected($preset['type'] === 'vehicle' && $preset['id'] === $v->id || (string) old('vehicle_id') === (string) $v->id)>{{ $v->label }} — {{ $v->customer->name }}</option>
          @endforeach
        </select>
        @error('vehicle_id')<div class="error">{{ $message }}</div>@enderror
      </div>
    </div>

    <p class="faint">Only the list matching your lifecycle choice is used. The form starts as a <b>draft</b> — fill answers next, and it locks into a sealed snapshot on completion.</p>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <button class="btn btn-primary">📄 Issue form</button>
      <a class="btn btn-ghost" href="{{ route('documents.index') }}">Cancel</a>
    </div>
  </form>
</div>
@endsection
