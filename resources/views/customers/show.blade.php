@extends('layouts.app', ['title' => $customer->name])

@section('content')
<div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:14px">
  <span class="badge on">CUSTOMER</span>
  @if ($customer->lead)<span class="badge">from lead · {{ $customer->lead->source ?: 'n/a' }}</span>@endif
  <div class="spacer" style="flex:1"></div>
  @can('module.manage', 'customers')
    <a class="btn btn-sm" href="{{ route('customers.edit', $customer) }}">Edit customer</a>
  @endcan
  @can('module.manage', 'vehicles')
    <a class="btn btn-primary btn-sm" href="{{ route('customers.vehicles.create', $customer) }}">+ Add vehicle</a>
  @endcan
</div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(320px,1fr));align-items:start">
  <div>
    <div class="card" style="margin-bottom:14px">
      <h3>Contact</h3>
      <p style="margin:0 0 4px"><b>{{ $customer->name }}</b></p>
      @if ($customer->phone)<p style="margin:4px 0">📞 <a href="tel:{{ preg_replace('/\D/', '', $customer->phone) }}">{{ $customer->phone }}</a></p>@endif
      @if ($customer->email)<p style="margin:4px 0">✉️ <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></p>@endif
      @if ($customer->address)<p class="muted" style="margin:4px 0">📍 {{ $customer->address }}</p>@endif
      @if ($customer->notes)<div class="muted" style="margin-top:10px;padding:10px;border:1px dashed var(--line);border-radius:9px">📝 {{ $customer->notes }}</div>@endif
      <p class="faint" style="margin:10px 0 0">Customer since {{ $customer->created_at->format('M j, Y') }}</p>
    </div>

    <div class="card" style="margin-bottom:14px">
      <h3>Repair orders ({{ $customer->repairOrders->count() }})</h3>
      @forelse ($customer->repairOrders as $ro)
        <div style="display:flex;gap:10px;align-items:center;padding:9px 0;border-bottom:1px solid var(--line-soft)">
          <div><b><a href="{{ route('repairs.show', $ro) }}">{{ $ro->ro_no }}</a></b><div class="faint">{{ $ro->vehicle?->label }}</div></div>
          <span class="badge" style="margin-left:auto"><i style="background:{{ $stageColor[$ro->stage] ?? '#94a6c7' }}"></i>{{ $stageMap[$ro->stage] ?? $ro->stage }}</span>
          @if ($money)<b style="color:var(--good)">${{ number_format((float) $ro->revenueBasis(), 0) }}</b>@endif
        </div>
      @empty
        <p class="faint">No repair orders yet.</p>
      @endforelse
      @if ($customer->vehicles->isNotEmpty())
        @can('module.manage', 'repairs')
          <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="{{ route('repairs.create', ['customer_id' => $customer->id]) }}">🔧 New repair order</a>
        @endcan
      @endif
      @unless ($money)
        <p class="faint" style="margin:10px 0 0">🔒 Amounts hidden for your role.</p>
      @endunless
    </div>

    @if ($canDocs ?? false)
    <div class="card" style="margin-bottom:14px">
      <h3>📄 Documents ({{ $customer->documents->count() }})</h3>
      @forelse ($customer->documents->take(5) as $doc)
        @php $inst = $doc->formInstance; @endphp
        <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft)">
          <div><b><a href="{{ route('documents.show', $doc) }}">{{ $doc->label }}</a></b>
            <div class="faint">@if ($inst?->repairOrder){{ $inst->repairOrder->ro_no }} · @endif{{ $doc->created_at->format('M j, Y') }}</div></div>
          <span class="badge {{ $inst?->status === 'completed' ? 'on' : ($inst?->status === 'void' ? 'off' : '') }}" style="margin-left:auto">{{ ucfirst($inst?->status ?? '—') }}</span>
        </div>
      @empty
        <p class="faint">No forms filed against this customer yet.</p>
      @endforelse
      @can('module.manage', 'documents')
        <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="{{ route('documents.create', ['for' => 'customer', 'id' => $customer->id]) }}">📄 New form for {{ $customer->first_name }}</a>
      @endcan
    </div>
    @endif

    @if ($canClaims ?? false)
    <div class="card" style="margin-bottom:14px">
      <h3>🛡️ Claims ({{ $customer->claims->count() }})</h3>
      @php $cstMap = \App\Models\ClaimStatus::orderBy('sort')->get()->keyBy('key'); @endphp
      @forelse ($customer->claims->take(5) as $cl)
        @php $cst = $cstMap[$cl->status_key] ?? null; @endphp
        <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft)">
          <div><b><a href="{{ route('claims.show', $cl) }}">{{ $cl->insurer }}</a></b>
            <span class="faint">@if ($cl->claim_number)· {{ $cl->claim_number }}@endif · {{ $cl->created_at->format('M j, Y') }}</span></div>
          <span class="badge" style="margin-left:auto"><i style="background:{{ $cst->color ?? '#94a6c7' }}"></i>{{ $cst->label ?? ucfirst($cl->status_key) }}</span>
        </div>
      @empty
        <p class="faint">No claims on file for this customer yet.</p>
      @endforelse
      @can('module.manage', 'claims')
        <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="{{ route('claims.create', ['customer_id' => $customer->id]) }}">🛡️ File claim for {{ $customer->first_name }}</a>
      @endcan
    </div>
    @endif

    <div class="card">
      <h3>Trail</h3>
      @forelse ($history as $a)
        <div style="display:flex;gap:8px;padding:6px 0;border-bottom:1px solid var(--line-soft)">
          <span class="badge"><i></i>{{ $a->action }}</span>
          <span class="faint" style="margin-left:auto">{{ $a->user?->name ?? '—' }} · {{ $a->created_at->diffForHumans() }}</span>
        </div>
      @empty <p class="faint">No activity yet.</p>
      @endforelse
    </div>
  </div>

  <div class="card">
    <h3>Vehicles ({{ $customer->vehicles->count() }}) <span class="faint">— one customer, many vehicles (spec §8)</span></h3>
    @forelse ($customer->vehicles as $v)
      <div class="card" style="background:var(--card-2);margin-bottom:12px;box-shadow:none">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
          <b style="font-size:15.5px">🚗 {{ $v->label ?: 'Vehicle' }}</b>
          <span class="faint">{{ $v->color }}</span>
          <span style="margin-left:auto;display:flex;gap:6px">
            @can('module.manage', 'repairs')
              <a class="btn btn-ghost btn-sm" href="{{ route('repairs.create', ['vehicle_id' => $v->id]) }}">🔧 New RO</a>
            @endcan
            @can('module.manage', 'vehicles')
              <a class="btn btn-ghost btn-sm" href="{{ route('vehicles.edit', $v) }}">Edit / photos</a>
            @endcan
          </span>
        </div>
        <div class="faint" style="display:grid;grid-template-columns:1fr 1fr;gap:3px 14px;margin-bottom:10px">
          <span>VIN: {{ $v->vin ?: '—' }}</span>
          <span>Plate: {{ $v->plate ?: '—' }}</span>
          <span>Mileage: {{ $v->mileage ? number_format($v->mileage).' mi' : '—' }}</span>
          <span>Insurer: {{ $v->insurer_name ?: '—' }}</span>
        </div>
        @if ($v->damage_desc)<div class="muted" style="font-size:13px;margin-bottom:10px">⛈ {{ \Illuminate\Support\Str::limit($v->damage_desc, 140) }}</div>@endif
        @if ($v->photos->isNotEmpty())
          <div class="photos">
            @foreach ($v->photos->take(4) as $photo)
              <img class="thumb" src="{{ route('vehicle-photos.show', $photo) }}" alt="vehicle photo" loading="lazy">
            @endforeach
            @if ($v->photos->count() > 4)<span class="badge">+{{ $v->photos->count() - 4 }}</span>@endif
          </div>
        @else
          <div class="faint">📸 No photos yet — use Edit / photos to upload.</div>
        @endif
      </div>
    @empty
      <p class="muted">No vehicles on file.</p>
      @can('module.manage', 'vehicles')
        <a class="btn btn-primary" href="{{ route('customers.vehicles.create', $customer) }}">+ Add the first vehicle</a>
      @endcan
    @endforelse
  </div>
</div>
@endsection
