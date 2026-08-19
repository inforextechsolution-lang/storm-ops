@extends('layouts.app', ['title' => 'Communications'])

@section('content')
<div class="card" style="margin-bottom:14px">
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center">
    <div><div class="faint">Today</div><b style="font-size:22px">{{ $stats['today'] }}</b></div>
    <div><div class="faint">This week</div><b style="font-size:22px">{{ $stats['week'] }}</b></div>
    <span style="margin-left:auto">
      @if ($connected)
        <span class="badge on">✅ SMS integration connected</span>
      @else
        <span class="badge">🔌 SMS/Email: Integration Ready · <b>Not Connected</b> — messages are logged on file, nothing is faked</span>
      @endif
    </span>
  </div>
</div>

<div class="grid2" style="align-items:start">
  <div class="card">
    <h3 style="margin-top:0">Log</h3>
    <form method="get" style="display:flex;gap:8px;margin-bottom:10px;flex-wrap:wrap">
      <input class="input" name="q" value="{{ request('q') }}" placeholder="Search body / phone / customer…" style="flex:1;min-width:150px">
      <select class="input" name="channel" style="width:auto">
        <option value="">All channels</option>
        @foreach (['sms','email','call','note'] as $ch)<option value="{{ $ch }}" @selected(request('channel') === $ch)>{{ strtoupper($ch) }}</option>@endforeach
      </select>
      <button class="btn btn-ghost btn-sm">Filter</button>
    </form>
    @forelse ($logs as $l)
      <div style="display:flex;gap:10px;padding:9px 0;border-bottom:1px solid var(--line-soft)">
        <div style="font-size:18px">@switch($l->channel)@case('sms') 💬 @break @case('email') ✉️ @break @case('call') 📞 @break @default 📝@endswitch</div>
        <div style="flex:1">
          <b style="font-size:13.5px">
            @if ($l->customer)<a href="{{ route('customers.show', $l->customer) }}">{{ $l->customer->name }}</a>@elseif ($l->lead){{ $l->lead->name }} (lead)@else—@endif
          </b>
          <span class="faint">· {{ $l->user->name ?? 'System' }} · {{ $l->created_at->diffForHumans() }}</span>
          <div class="muted" style="font-size:13px;margin-top:2px">{{ $l->body }}</div>
        </div>
        <span class="badge {{ in_array($l->status, ['sent','logged']) ? 'on' : '' }}" style="align-self:flex-start">
          {{ $l->status === 'not_connected' ? '📁 On file' : ucfirst($l->status) }}
        </span>
      </div>
    @empty
      <span class="muted">Nothing logged yet — every call, text and note lands here.</span>
    @endforelse
    {{ $logs->links() }}
  </div>

  <div class="card">
    <h3 style="margin-top:0">New message / note</h3>
    @can('module.manage', 'communications')
    <form method="post" action="{{ route('comms.store') }}">@csrf
      <div class="field"><label>Customer *</label>
        <select class="input" name="customer_id" required><option value="">Choose…</option>
          @foreach ($customers as $cu)<option value="{{ $cu->id }}">{{ $cu->name }}{{ $cu->phone ? ' · '.$cu->phone : '' }}</option>@endforeach
        </select>
      </div>
      <div class="field"><label>Channel *</label>
        <select class="input" name="channel" required>
          <option value="sms">💬 SMS</option><option value="email">✉️ Email</option>
          <option value="call">📞 Call (log)</option><option value="note">📝 Internal note</option>
        </select>
      </div>
      <div class="field"><label>Message *</label><textarea class="input" name="body" required style="min-height:110px" placeholder="Type the message or call summary…"></textarea></div>
      <button class="btn">Send / Log</button>
      @unless ($connected)<div class="faint" style="margin-top:8px">SMS/Email will be saved to the log until the integration is connected (ask us to plug in Twilio).</div>@endunless
    </form>
    @else
      <span class="muted">Your role can view the log; managers send.</span>
    @endcan
  </div>
</div>
@endsection
