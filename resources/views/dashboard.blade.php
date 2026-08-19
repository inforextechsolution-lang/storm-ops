@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
@if (! $currentCompany)
  <div class="card">
    <h3>🌩️ Platform view</h3>
    <p class="muted">You're signed in as Super Admin without a company selected. Pick a company from the switcher (top-right) to operate inside it.</p>
  </div>
@else
  @php $isAgent = auth()->user()->hasRole('agent'); @endphp

  <div class="grid stats" style="margin-bottom:14px">
    <div class="card stat"><span class="k">{{ $isAgent ? 'My Active Storms' : 'Active Storms' }}</span><div class="v">{{ $stats['active_storms'] }}</div>{!! \App\Support\Icon::get('storm') !!}</div>
    <div class="card stat"><span class="k">{{ $isAgent ? 'My Leads' : 'Total Leads' }}</span><div class="v">{{ $stats['leads_total'] }}</div>{!! \App\Support\Icon::get('target') !!}</div>
    <div class="card stat"><span class="k">Brand New</span><div class="v">{{ $stats['leads_new'] }}</div>{!! \App\Support\Icon::get('bolt') !!}</div>
    <div class="card stat"><span class="k">Follow-ups Due</span><div class="v">{{ $stats['followups_due'] }}</div>{!! \App\Support\Icon::get('audit') !!}</div>
    <div class="card stat"><span class="k">Customers</span><div class="v">{{ $stats['customers'] }}</div>{!! \App\Support\Icon::get('people') !!}</div>
    <div class="card stat"><span class="k">Vehicles</span><div class="v">{{ $stats['vehicles'] }}</div>{!! \App\Support\Icon::get('car') !!}</div>
    <div class="card stat"><span class="k">Repairs Active</span><div class="v">{{ $stats['repairs_active'] }}</div>{!! \App\Support\Icon::get('wrench') !!}</div>
    <div class="card stat"><span class="k">Delivered</span><div class="v">{{ $stats['repairs_done'] }}</div>{!! \App\Support\Icon::get('shield') !!}</div>
  </div>

  @if ($financials)
    <div class="grid stats" style="margin-bottom:14px">
      <div class="card stat money"><span class="k">Estimated Pipeline</span><div class="v">${{ number_format($financials['estimated'], 0) }}</div></div>
      <div class="card stat money"><span class="k">Billed (Final)</span><div class="v">${{ number_format($financials['billed'], 0) }}</div></div>
      <div class="card stat money"><span class="k">Collected</span><div class="v">${{ number_format($financials['paid'], 0) }}</div></div>
    </div>
  @else
    <div class="card" style="margin-bottom:14px;display:flex;gap:10px;align-items:center">
      <span style="color:var(--amber)">{!! \App\Support\Icon::get('lock') !!}</span>
      <span class="muted">Financial totals are hidden for your role. Management can enable them in <b>Settings → Permissions</b>.</span>
    </div>
  @endif

  @if ($shopFloor)
    <div class="card" style="margin-bottom:14px">
      <h3>🔧 Shop floor <span class="faint">— live stage counts, tap a stage to open the board</span></h3>
      <div style="display:flex;gap:9px;flex-wrap:wrap">
        @foreach ($shopFloor as $s)
          <a href="{{ route('repairs.index', ['view' => 'list', 'stage' => $s['key']]) }}" class="badge" style="text-decoration:none;padding:7px 13px;font-size:13px">
            <i style="background:{{ $s['color'] ?? '#94a6c7' }}"></i>{{ $s['label'] }} <b>{{ $s['count'] }}</b>@if ($s['terminal']) 🏁@endif
          </a>
        @endforeach
      </div>
    </div>
  @endif

  @if ($recent->isNotEmpty())
    <div class="card">
      <h3>Recent activity</h3>
      <div class="tbl-wrap"><table class="tbl">
        <thead><tr><th>When</th><th>Who</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($recent as $a)
            <tr>
              <td class="faint">{{ $a->created_at->diffForHumans() }}</td>
              <td>{{ $a->user?->name ?? '—' }}</td>
              <td><span class="badge"><i></i>{{ $a->action }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table></div>
    </div>
  @endif
@endif

@if (auth()->user()->isSuper() || auth()->user()->hasRole('owner', 'manager'))
  <div class="card" style="margin-top:14px">
    <h3>🗺️ Storm-Ops roadmap — what unlocks next</h3>
    <div class="roadmap">
      @foreach (config('stormops.modules') as $key => $mod)
        @if ($mod['phase'] > config('stormops.current_phase', 1))
          <span class="soon">{!! \App\Support\Icon::get($mod['icon']) !!} {{ $mod['label'] }} <span class="phase-tag">PHASE {{ $mod['phase'] }}</span></span>
        @endif
      @endforeach
    </div>
    <p class="faint" style="margin:12px 0 0">All five phases shipped, plus the signature draw-pad and secure customer self-sign links. Next up: connect the SMS provider to send links and alerts automatically.</p>
  </div>
@endif
@endsection
