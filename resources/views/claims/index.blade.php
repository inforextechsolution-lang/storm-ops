@extends('layouts.app', ['title' => 'Claims'])

@section('content')
<div class="card" style="margin-bottom:14px">
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center">
    <div><div class="faint">Open claims</div><b style="font-size:22px">{{ $kpis['open'] }}</b></div>
    <div><div class="faint">Approved</div><b style="font-size:22px">{{ $kpis['approved'] }}</b></div>
    @can('module.view', 'financials')
    <div><div class="faint">Approved $</div><b style="font-size:22px">${{ number_format($kpis['approvedSum'], 0) }}</b></div>
    <div><div class="faint">Supplements approved</div><b style="font-size:22px">${{ number_format($kpis['supmoney'], 0) }}</b></div>
    @endcan
    <span style="margin-left:auto">
      @can('module.manage', 'claims')<a class="btn" href="{{ route('claims.create') }}">＋ File a claim</a>@endcan
    </span>
  </div>
</div>

<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:160px">
      <label>Search</label>
      <input class="input" name="q" value="{{ request('q') }}" placeholder="Claim #, customer…">
    </div>
    <div class="field" style="margin:0">
      <label>Status</label>
      <select class="input" name="status">
        <option value="">All statuses</option>
        @foreach ($statuses as $st)
          <option value="{{ $st->key }}" @selected(request('status') === $st->key)>{{ $st->label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field" style="margin:0">
      <label>Insurer</label>
      <input class="input" name="insurer" value="{{ request('insurer') }}" placeholder="State Farm…">
    </div>
    <button class="btn btn-ghost">Filter</button>
  </form>
</div>

<div class="card">
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr>
      <th>Customer</th><th>Insurer</th><th>Claim #</th><th>Status</th>
      <th style="text-align:right">Deductible</th><th style="text-align:right">Approved</th><th>Filed</th><th></th>
    </tr></thead>
    <tbody>
    @forelse ($claims as $c)
      @php $st = $statuses->firstWhere('key', $c->status_key); @endphp
      <tr>
        <td><a href="{{ route('customers.show', $c->customer) }}">{{ $c->customer->name }}</a></td>
        <td>{{ $c->insurer }}</td>
        <td class="muted">{{ $c->claim_number ?: '—' }}</td>
        <td><span class="badge"><i style="background:{{ $st->color ?? '#94a6c7' }}"></i>{{ $st->label ?? ucfirst($c->status_key) }}</span></td>
        <td style="text-align:right">{{ $c->deductible !== null ? '$'.number_format($c->deductible, 0) : '—' }}</td>
        <td style="text-align:right">{{ $c->approved_amount !== null ? '$'.number_format($c->approved_amount, 0) : '—' }}</td>
        <td class="muted">{{ $c->created_at->format('M j') }}</td>
        <td><a class="btn btn-ghost btn-sm" href="{{ route('claims.show', $c) }}">Open</a></td>
      </tr>
    @empty
      <tr><td colspan="8" class="muted" style="text-align:center;padding:26px">No claims yet — file your first one when a customer signs. 🛡️</td></tr>
    @endforelse
    </tbody>
  </table></div>
  {{ $claims->links() }}
</div>
@endsection
