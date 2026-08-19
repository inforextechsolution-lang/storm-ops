@extends('layouts.app', ['title' => 'Commission · '.$user->name])

@section('content')
<div class="page-head">
  <div>
    <h2 style="margin:0">💰 {{ $user->name }}</h2>
    <span class="muted">{{ $start->format('M j') }} → {{ $end->format('M j') }}</span>
  </div>
  <a class="btn btn-ghost" href="{{ route('commissions.index', ['start' => $start->toDateString(), 'end' => $end->toDateString()]) }}">← Board</a>
</div>

<div class="grid2" style="align-items:start">
  <div class="card">
    <h3 style="margin-top:0">Contributing repairs</h3>
    @if ($row)
      <div class="tbl-wrap"><table class="tbl">
        <thead><tr><th>RO</th><th>Stage</th><th>Payment</th><th style="text-align:right">Basis</th></tr></thead>
        <tbody>
          @foreach ($row['lines'] as $l)
          <tr>
            <td><a href="{{ route('repairs.show', $l['ro_id']) }}">{{ $l['ro_no'] }}</a></td>
            <td class="muted">delivered</td>
            <td class="muted">{{ str_replace('_',' ',$l['payment_status']) }}</td>
            <td style="text-align:right">${{ number_format($l['basis'], 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table></div>
      <div class="kv" style="margin-top:10px"><span>Basis total</span><b>${{ number_format($row['basis'], 2) }}</b></div>
      <div class="kv"><span>Rule</span><b>{{ $row['rule']?->describe() ?? '⚠️ none set' }}</b></div>
      <div class="kv"><span>Earned</span><b>{{ $row['earned'] !== null ? '$'.number_format($row['earned'], 2) : '—' }}</b></div>
    @else
      <span class="muted">No delivered ROs attributed in this period.</span>
    @endif
  </div>

  <div class="card">
    <h3 style="margin-top:0">Payout history</h3>
    @forelse ($payouts as $p)
      <div style="display:flex;gap:8px;padding:7px 0;border-bottom:1px solid var(--line-soft)">
        <span>{{ $p->period_start->format('M Y') }} — ${{ number_format($p->amount, 2) }}</span>
        <span class="badge {{ $p->status === 'paid' ? 'on' : '' }}" style="margin-left:auto">{{ ucfirst($p->status) }}</span>
      </div>
    @empty <span class="muted">No payouts yet.</span>@endforelse
  </div>
</div>
@endsection
