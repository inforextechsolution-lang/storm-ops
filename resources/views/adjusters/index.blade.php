@extends('layouts.app', ['title'=>'Adjusters'])

@section('content')
<div class="card" style="margin-bottom:14px;display:flex;gap:12px;align-items:center">
  <div><b>Adjusters</b><div class="faint">Reusable carrier contacts — every claim communication is tied to the claim.</div></div>
  <span style="margin-left:auto"><a class="btn" href="{{ route('adjusters.create') }}">＋ Add adjuster</a></span>
</div>
<div class="card">
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>Name</th><th>Carrier</th><th>Email</th><th>Phone</th><th></th></tr></thead>
    <tbody>
    @forelse($adjusters as $a)
      <tr><td><b>{{ $a->name }}</b></td><td>{{ $a->carrier ?? '—' }}</td><td class="muted">{{ $a->email ?? '—' }}</td><td class="muted">{{ $a->phone ?? '—' }}</td><td><a class="btn btn-ghost btn-sm" href="{{ route('adjusters.edit',$a) }}">Edit</a></td></tr>
    @empty
      <tr><td colspan="5" class="muted" style="text-align:center;padding:22px">No adjusters yet — add one from a claim or here.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  {{ $adjusters->links() }}
</div>
@endsection
