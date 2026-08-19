@extends('layouts.app', ['title' => 'Commissions'])

@section('content')
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0"><label>Period start</label><input class="input" type="date" name="start" value="{{ $start->toDateString() }}"></div>
    <div class="field" style="margin:0"><label>Period end</label><input class="input" type="date" name="end" value="{{ $end->toDateString() }}"></div>
    <button class="btn btn-ghost">Apply</button>
    @can('module.manage', 'commissions')
    <form method="post" action="{{ route('commissions.generate') }}" style="margin-left:auto">@csrf
      <input type="hidden" name="start" value="{{ $start->toDateString() }}">
      <input type="hidden" name="end" value="{{ $end->toDateString() }}">
      <button class="btn">⚙️ Generate payouts for this period</button>
    </form>
    @endcan
  </form>
</div>

<div class="grid2" style="align-items:start">
  <div>
    <div class="card">
      <h3 style="margin-top:0">Leaderboard — delivered ROs, {{ $start->format('M j') }} → {{ $end->format('M j') }}</h3>
      <div class="tbl-wrap"><table class="tbl">
        <thead><tr><th>Team member</th><th style="text-align:right">ROs</th><th style="text-align:right">Basis</th><th>Rule</th><th style="text-align:right">Earned</th><th></th></tr></thead>
        <tbody>
        @forelse ($ledger as $row)
          <tr>
            <td>{{ $row['user']->name }} <span class="faint">· {{ $row['user']->role }}</span></td>
            <td style="text-align:right">{{ $row['ro_count'] }}</td>
            <td style="text-align:right">${{ number_format($row['basis'], 0) }}</td>
            <td class="muted">{{ $row['rule']?->describe() ?? '⚠️ no rule set' }}</td>
            <td style="text-align:right"><b>{{ $row['earned'] !== null ? '$'.number_format($row['earned'], 2) : '—' }}</b></td>
            <td><a class="btn btn-ghost btn-sm" href="{{ route('commissions.show', ['user' => $row['user']->id, 'start' => $start->toDateString(), 'end' => $end->toDateString()]) }}">Detail</a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="muted" style="text-align:center;padding:22px">No delivered ROs in this period yet.</td></tr>
        @endforelse
        </tbody>
      </table></div>
    </div>

    <div class="card">
      <h3 style="margin-top:0">Payouts</h3>
      @forelse ($payouts as $p)
        <div style="display:flex;gap:9px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft)">
          <div>
            <b style="font-size:13.5px">{{ $p->user->name }} — ${{ number_format($p->amount, 2) }}</b>
            <div class="faint">{{ $p->period_start->format('M j') }} → {{ $p->period_end->format('M j') }} · {{ $p->ro_count }} ROs · basis ${{ number_format($p->basis_total, 0) }}</div>
          </div>
          <span style="margin-left:auto;display:flex;gap:6px;align-items:center">
            <span class="badge {{ $p->status === 'paid' ? 'on' : '' }}">{{ ucfirst($p->status) }}</span>
            @can('module.manage', 'commissions')
              @if ($p->status === 'pending')
                <form method="post" action="{{ route('commissions.decide', $p) }}">@csrf @method('PATCH')
                  <input type="hidden" name="action" value="approve"><button class="btn btn-ghost btn-sm">Approve</button></form>
                <form method="post" action="{{ route('commissions.decide', $p) }}">@csrf @method('PATCH')
                  <input type="hidden" name="action" value="reopen"><button class="btn btn-ghost btn-sm">✕</button></form>
              @elseif ($p->status === 'approved')
                <form method="post" action="{{ route('commissions.decide', $p) }}">@csrf @method('PATCH')
                  <input type="hidden" name="action" value="pay"><button class="btn btn-ghost btn-sm">💸 Mark paid</button></form>
              @endif
            @endcan
          </span>
        </div>
      @empty
        <span class="muted">No payouts yet — generate them for a period once ROs deliver.</span>
      @endforelse
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0">Commission rules</h3>
    @forelse ($rules as $r)
      <div style="display:flex;gap:9px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line-soft);{{ $r->active ? '' : 'opacity:.5' }}">
        <div>
          <b style="font-size:13.5px">{{ $r->user?->name ?? ('Role: '.$r->role) }}</b>
          <div class="faint">{{ $r->describe() }}@if ($r->notes) · {{ $r->notes }}@endif</div>
        </div>
        @can('module.manage', 'commissions')
        <span style="margin-left:auto;display:flex;gap:6px">
          <form method="post" action="{{ route('commissions.rules.toggle', $r) }}">@csrf @method('PATCH')
            <button class="btn btn-ghost btn-sm">{{ $r->active ? '⏸' : '▶️' }}</button></form>
          <form method="post" action="{{ route('commissions.rules.destroy', $r) }}" onsubmit="return confirm('Delete this rule?')">@csrf @method('DELETE')
            <button class="btn btn-ghost btn-sm" style="color:var(--danger)">🗑</button></form>
        </span>
        @endcan
      </div>
    @empty
      <span class="muted">No rules yet — add a default for the agent role, then override per person as deals evolve.</span>
    @endforelse

    @can('module.manage', 'commissions')
    <h4 style="margin:16px 0 6px">Add rule</h4>
    @if ($errors->any())<div class="muted" style="color:var(--danger);margin-bottom:8px">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('commissions.rules.store') }}">@csrf
      <div class="field"><label>Person (or leave blank for role default)</label>
        <select class="input" name="user_id"><option value="">— role default —</option>
          @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }} · {{ $u->role }}</option>@endforeach
        </select>
      </div>
      <div class="field"><label>Role (used when person is blank)</label>
        <select class="input" name="role"><option value="">—</option>
          @foreach (['agent','tech','office','manager'] as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
        </select>
      </div>
      <div class="grid2">
        <div class="field"><label>% of basis</label><input class="input" type="number" step="0.01" min="0" max="100" name="percent" placeholder="10"></div>
        <div class="field"><label>Flat $ per RO</label><input class="input" type="number" step="0.01" min="0" name="flat_amount" placeholder="50"></div>
      </div>
      <div class="field"><label>Notes</label><input class="input" name="notes"></div>
      <button class="btn btn-ghost">＋ Add rule</button>
    </form>
    @endcan
  </div>
</div>
@endsection
