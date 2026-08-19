@extends('layouts.app', ['title' => 'Customers'])

@section('content')
<div class="card" style="margin-bottom:14px">
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <div class="field" style="margin:0;flex:1;min-width:220px">
      <label>Search customers</label>
      <input class="input" name="q" value="{{ request('q') }}" placeholder="Name, phone, email…">
    </div>
    <button class="btn">Search</button>
    <span class="faint">Customers are born from converted leads — see <a href="{{ route('leads.index') }}">Leads</a>.</span>
  </form>
</div>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Customer</th><th>Contact</th><th>Vehicles</th><th>Repair Orders</th><th>Since</th><th></th></tr></thead>
  <tbody>
    @forelse ($customers as $c)
      <tr>
        <td><b><a href="{{ route('customers.show', $c) }}">{{ $c->name }}</a></b>
          @if ($c->address)<div class="faint">📍 {{ $c->address }}</div>@endif</td>
        <td class="muted">
          @if ($c->phone)<div>{{ $c->phone }}</div>@endif
          @if ($c->email)<div class="faint">{{ $c->email }}</div>@endif
        </td>
        <td><b>{{ $c->vehicles_count }}</b></td>
        <td><b>{{ $c->repair_orders_count }}</b></td>
        <td class="faint">{{ $c->created_at->format('M j, Y') }}</td>
        <td style="text-align:right"><a class="btn btn-ghost btn-sm" href="{{ route('customers.show', $c) }}">Open 360°</a></td>
      </tr>
    @empty
      <tr><td colspan="6" class="muted" style="text-align:center;padding:36px">No customers yet — convert a signed lead and the record creates itself.</td></tr>
    @endforelse
  </tbody>
</table></div>
{{ $customers->links() }}
@endsection
