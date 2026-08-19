@extends('layouts.app', ['title' => 'Activity Log'])

@section('content')
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr></thead>
  <tbody>
    @forelse ($activities as $a)
      <tr>
        <td class="faint" style="white-space:nowrap">{{ $a->created_at->format('M j, g:i A') }}</td>
        <td>{{ $a->user?->name ?? '—' }}</td>
        <td><span class="badge"><i></i>{{ $a->action }}</span></td>
        <td class="faint">{{ $a->subject_type ? class_basename($a->subject_type).' #'.$a->subject_id : '' }}{{ $a->meta ? ' · '.collect($a->meta)->map(fn($v,$k)=>"$k: $v")->implode(' · ') : '' }}</td>
        <td class="faint">{{ $a->ip }}</td>
      </tr>
    @empty
      <tr><td colspan="5" class="muted" style="text-align:center;padding:32px">Nothing logged yet — actions across the system land here.</td></tr>
    @endforelse
  </tbody>
</table></div>
{{ $activities->links() }}
@endsection
