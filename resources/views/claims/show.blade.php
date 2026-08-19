@extends('layouts.app', ['title' => 'Claim · '.$claim->insurer])

@section('content')
@php $st = $statuses->firstWhere('key', $claim->status_key); @endphp
<div class="page-head">
  <div>
    <h2 style="margin:0">🛡️ {{ $claim->insurer }}{{ $claim->claim_number ? ' · '.$claim->claim_number : '' }}</h2>
    <span class="badge"><i style="background:{{ $st->color ?? '#94a6c7' }}"></i>{{ $st->label ?? ucfirst($claim->status_key) }}</span>
    <a class="muted" href="{{ route('customers.show', $claim->customer) }}">{{ $claim->customer->name }}</a>
    @if ($claim->vehicle)<span class="faint">· {{ $claim->vehicle->year }} {{ $claim->vehicle->make }} {{ $claim->vehicle->model }}</span>@endif
    @if ($claim->repairOrder)<a class="faint" href="{{ route('repairs.show', $claim->repairOrder) }}">· {{ $claim->repairOrder->ro_no }}</a>@endif
    @if($claim->storm)<span class="faint">· Storm {{ $claim->storm->name }}</span>@endif
    @if($claim->priority && $claim->priority!=='normal')<span class="badge" style="background:#fef3c7">{{ ucfirst($claim->priority) }} priority</span>@endif
  </div>
  <span style="display:flex;gap:8px">
    @can('module.manage', 'claims')<a class="btn btn-ghost" href="{{ route('claims.edit', $claim) }}">✏️ Edit</a>@endcan
  </span>
</div>

<div class="grid2" style="align-items:start">
  <div>
    <div class="card">
      <h3 style="margin-top:0">Details</h3>
      <div class="kv"><span>Policy #</span><b>{{ $claim->policy_number ?: '—' }}</b></div>
      <div class="kv"><span>Claim #</span><b>{{ $claim->claim_number ?: '—' }}</b></div>
      <div class="kv"><span>Loss date</span><b>{{ $claim->loss_date?->format('M j, Y') ?? '—' }}</b></div>
      <div class="kv"><span>Loss location</span><b>{{ $claim->loss_location ?: '—' }}</b></div>
      <div class="kv"><span>Inspection</span><b>{{ $claim->inspection_date?->format('M j, Y') ?? '—' }}</b></div>
      <div class="kv"><span>Adjuster</span><b>{{ $claim->adjuster->name ?? $claim->adjuster_name ?: '—' }}</b></div>
      <div class="kv"><span>Adjuster carrier</span><b>{{ $claim->adjuster->carrier ?? $claim->carrier ?? '—' }}</b></div>
      <div class="kv"><span>Adjuster phone</span><b>{{ $claim->adjuster->phone ?? $claim->adjuster_phone ?: '—' }}</b></div>
      <div class="kv"><span>Adjuster email</span><b>{{ $claim->adjuster->email ?? $claim->adjuster_email ?: '—' }}</b></div>
      <div class="kv"><span>Assigned</span><b>{{ $claim->assignedEmployee->name ?? '—' }}</b></div>
      <div class="kv"><span>Opened</span><b>{{ $claim->date_opened?->format('M j, Y') ?? $claim->created_at->format('M j, Y') }}</b></div>
      @if($claim->date_closed)<div class="kv"><span>Closed</span><b>{{ $claim->date_closed->format('M j, Y') }}</b></div>@endif
      @can('module.view', 'financials')
      <div class="kv"><span>Deductible</span><b>{{ $claim->deductible !== null ? '$'.number_format($claim->deductible, 2) : '—' }}</b></div>
      <div class="kv"><span>Approved</span><b>{{ $claim->approved_amount !== null ? '$'.number_format($claim->approved_amount, 2) : '—' }}</b></div>
      <div class="kv"><span>Approved supplements</span><b>${{ number_format($claim->approvedSupplementsTotal(), 2) }}</b></div>
      @endcan
      @if ($claim->notes)<p class="muted" style="margin:10px 0 0">{{ $claim->notes }}</p>@endif
    </div>

    <div class="card">
      <h3 style="margin-top:0">Status</h3>
      @can('module.manage', 'claims')
      <form method="post" action="{{ route('claims.status', $claim) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">@csrf @method('PATCH')
        <div class="field" style="margin:0;flex:1;min-width:170px">
          <label>Move to</label>
          <select class="input" name="to_status">
            @foreach ($statuses as $s)<option value="{{ $s->key }}" @selected($s->key === $claim->status_key)>{{ $s->label }}</option>@endforeach
          </select>
        </div>
        <div class="field" style="margin:0;flex:2;min-width:170px"><label>Note</label><input class="input" name="note" placeholder="optional"></div>
        <button class="btn btn-ghost">Move</button>
      </form>
      @endcan
      <div style="margin-top:12px">
        @foreach ($claim->statusHistory as $h)
          @php $hs = $statuses->firstWhere('key', $h->to_status); @endphp
          <div style="display:flex;gap:8px;align-items:baseline;padding:6px 0;border-bottom:1px solid var(--line-soft)">
            <span class="badge"><i style="background:{{ $hs->color ?? '#94a6c7' }}"></i>{{ $hs->label ?? ucfirst($h->to_status) }}</span>
            <span class="muted" style="font-size:12.5px">{{ $h->user->name ?? 'System' }} · {{ $h->created_at->diffForHumans() }}@if ($h->note) — {{ $h->note }}@endif</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div>
    <div class="card">
      <h3 style="margin-top:0">Supplements</h3>
      @forelse ($claim->supplements as $s)
        <div style="display:flex;gap:9px;align-items:center;padding:7px 0;border-bottom:1px solid var(--line-soft)">
          <div><b style="font-size:13.5px">${{ number_format($s->amount, 2) }}</b><div class="faint">{{ $s->description }}</div></div>
          <span style="margin-left:auto;display:flex;gap:6px;align-items:center">
            <span class="badge {{ $s->status === 'approved' ? 'on' : '' }}">{{ ucfirst($s->status) }}</span>
            @can('module.manage', 'claims')
              @if ($s->status !== 'approved')
              <form method="post" action="{{ route('supplements.decide', $s) }}">@csrf @method('PATCH')
                <input type="hidden" name="decision" value="approved"><button class="btn btn-ghost btn-sm">✓</button>
              </form>
              <form method="post" action="{{ route('supplements.decide', $s) }}">@csrf @method('PATCH')
                <input type="hidden" name="decision" value="denied"><button class="btn btn-ghost btn-sm">✕</button>
              </form>
              @endif
            @endcan
          </span>
        </div>
      @empty
        <span class="muted">No supplements yet.</span>
      @endforelse
      @can('module.manage', 'claims')
      <form method="post" action="{{ route('claims.supplements.store', $claim) }}" style="margin-top:12px">@csrf
        <div class="field"><label>Description</label><input class="input" name="description" required placeholder="Hidden damage: rail kink…"></div>
        <div class="field"><label>Reason</label><input class="input" name="reason" placeholder="Why needed — teardown found…"></div>
        <div class="field"><label>Amount $</label><input class="input" type="number" step="0.01" min="0" name="amount" required></div>
        <button class="btn btn-ghost btn-sm">＋ Submit supplement</button>
      </form>
      @endcan
    </div>

    <div class="card">
      <h3 style="margin-top:0">Estimates linked</h3>
      @forelse($claim->estimates as $e)
        <div style="display:flex;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid var(--line-soft)"><b>{{ $e->estimate_no }}</b><span class="badge">{{ ucfirst($e->status) }} v{{ $e->version }}</span><span class="faint">$ {{ number_format($e->total,0) }}</span><a class="btn btn-ghost btn-sm" style="margin-left:auto" href="{{ route('estimates.show',$e) }}">Open</a></div>
      @empty
        <div class="faint">No estimates — <a href="{{ route('estimates.create') }}?claim_id={{ $claim->id }}">create one</a> (operational, not insurer-certified).</div>
      @endforelse
    </div>

    <div class="card">
      <h3 style="margin-top:0">Submissions</h3>
      @forelse($claim->submissions as $s)
        <div style="display:flex;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid var(--line-soft)"><span class="badge">{{ ucfirst(str_replace('_',' ',$s->status)) }}</span><span class="faint">{{ $s->target_system ?? 'Manual' }} · {{ $s->reference_number ?? '—' }}</span><a class="btn btn-ghost btn-sm" style="margin-left:auto" href="{{ route('submissions.show',$s) }}">Open</a></div>
      @empty
        <div class="faint">No submissions — <a href="{{ route('submissions.create') }}?claim_id={{ $claim->id }}">prepare packet</a></div>
      @endforelse
    </div>

    <div class="card">
      <h3 style="margin-top:0">Payments — Approved ≠ Paid</h3>
      @forelse($claim->payments as $pay)
        <div style="display:flex;gap:8px;align-items:center;padding:4px 0;border-bottom:1px solid var(--line-soft)"><span class="badge">{{ ucfirst($pay->source) }}</span><b>${{ number_format($pay->amount,2) }}</b><span class="faint">{{ $pay->method ?? '' }} · {{ $pay->paid_at?->format('M j') }}</span></div>
      @empty
        <div class="faint">No payments — record via Payments. Insurance Paid vs Collected kept separate.</div>
      @endforelse
      <div class="faint" style="font-size:11px;margin-top:6px">Example flow: Approved $8,750 · Insurance paid $7,750 · Customer $1,000 · Collected $8,750 · Balance $0</div>
    </div>

    <div class="card">
      <h3 style="margin-top:0">Timeline —— Insurance Communication</h3>
      @can('module.manage','claims')
      <form method="post" action="{{ route('claims.timeline.store',$claim) }}" style="display:flex;gap:6px;margin-bottom:10px">@csrf
        <select class="input" name="event_type" style="width:140px"><option value="note">Note</option><option value="inspection">Inspection</option><option value="estimate_submitted">Estimate submitted</option><option value="adjuster_request">Adjuster request</option><option value="photos_uploaded">Photos uploaded</option><option value="supplement_submitted">Supplement submitted</option></select>
        <input class="input" name="title" placeholder="Title" style="flex:1">
        <input class="input" name="description" placeholder="Description / doc…" style="flex:1">
        <button class="btn btn-ghost btn-sm">Add</button>
      </form>
      @endcan
      @forelse(($timeline ?? $claim->timelineEvents) as $ev)
        <div style="display:flex;gap:8px;padding:6px 0;border-bottom:1px solid var(--line-soft)">
          <span class="faint" style="font-size:11px;min-width:70px">{{ $ev->created_at->format('M j') }}</span>
          <div><b style="font-size:13px">{{ $ev->title ?? ucfirst(str_replace('_',' ',$ev->event_type)) }}</b><div class="faint" style="font-size:12px">{{ $ev->description }} @if($ev->source!=='manual') · {{ $ev->source }} @endif</div></div>
          <span class="faint" style="margin-left:auto;font-size:11px">{{ $ev->user->name ?? 'system' }}</span>
        </div>
      @empty
        <div class="faint">No timeline events yet — Aug 18 Claim created → Aug 19 Inspection → Aug 22 Supplement approved … will show here.</div>
      @endforelse
    </div>

    @can('module.manage', 'claims')
    <div class="card">
      <form method="post" action="{{ route('claims.destroy', $claim) }}"  onsubmit="return confirm('Remove this claim from the board? (kept in audit history)')">@csrf @method('DELETE')
        <button class="btn btn-ghost btn-sm" style="color:var(--danger)">🗑 Remove claim</button>
      </form>
    </div>
    @endcan
  </div>
</div>
@endsection
