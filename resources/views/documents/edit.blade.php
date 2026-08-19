@extends('layouts.app', ['title' => 'Fill — '.$document->label])

@section('content')
@php $inst = $instance; $requiresSig = $inst->template_snapshot['requires_signature'] ?? false; @endphp
<div class="card" style="max-width:820px">
  <h3 style="margin-bottom:6px">{{ $inst->template_snapshot['name'] ?? $document->label }} <span class="faint">v{{ $inst->template_version }} · snapshot</span></h3>
  <div style="white-space:pre-line;padding:14px;border:1px solid var(--line-soft);border-radius:10px;background:var(--bg-soft);margin-bottom:16px">{{ $rendered }}</div>

  @php $roNo = $inst->repairOrder?->ro_no; @endphp
  <form method="post" action="{{ route('documents.update', $document) }}">
    @csrf @method('put')

    @foreach (($inst->template_snapshot['fields'] ?? []) as $f)
      @php
        $name = $f['name']; $type = $f['type'] ?? 'text'; $req = $f['required'] ?? false;
        $label = str_replace('{{ro_no}}', $roNo ?? '', $f['label'] ?? $name);
        $value = old("f.$name", $inst->data[$name] ?? null);
      @endphp
      <div class="field">
        @if ($type === 'checkbox')
          <label class="check">
            <input type="checkbox" name="f[{{ $name }}]" value="1" @checked($value)>
            <span>{{ $label }} @if ($req)<b style="color:var(--bad)">*</b>@endif</span>
          </label>
        @elseif ($type === 'textarea')
          <label>{{ $label }} @if ($req)<b style="color:var(--bad)">*</b>@endif</label>
          <textarea class="input" name="f[{{ $name }}]">{{ $value }}</textarea>
        @elseif ($type === 'dropdown')
          <label>{{ $label }} @if ($req)<b style="color:var(--bad)">*</b>@endif</label>
          <select class="input" name="f[{{ $name }}]">
            <option value="">— choose —</option>
            @foreach (($f['options'] ?? []) as $opt)
              <option value="{{ $opt }}" @selected($value === $opt)>{{ $opt }}</option>
            @endforeach
          </select>
        @elseif ($type === 'radio')
          <label>{{ $label }} @if ($req)<b style="color:var(--bad)">*</b>@endif</label>
          <div class="checks">
            @foreach (($f['options'] ?? []) as $opt)
              <label class="check"><input type="radio" name="f[{{ $name }}]" value="{{ $opt }}" @checked($value === $opt)> <span>{{ $opt }}</span></label>
            @endforeach
          </div>
        @else
          <label>{{ $label }} @if ($req)<b style="color:var(--bad)">*</b>@endif{{ $type === 'initials' ? ' <span class="faint">(2–4 letters)</span>' : '' }}</label>
          <input class="input" type="{{ $type === 'date' ? 'date' : 'text' }}" name="f[{{ $name }}]" value="{{ $value }}" {{ $type === 'initials' ? 'maxlength=6 style=max-width:140px;text-transform:uppercase' : '' }}>
        @endif
      </div>
    @endforeach

    @if ($requiresSig)
      <div class="card" style="background:var(--bg-soft);box-shadow:none;margin-bottom:16px">
        <h3>✍️ Signature <span class="faint">— signer draws below (P2-B); or hand it to the customer remotely with a self-sign link from the form page (P2-C)</span></h3>
        <div class="field">
          <label>Signer name (customer / authorized party) <b style="color:var(--bad)">*</b> <span class="faint">— must differ from you; completed_by ≠ signed_by</span></label>
          <input class="input" name="signed_by_name" value="{{ old('signed_by_name', $inst->customer?->name) }}" maxlength="120">
          @error('signed_by_name')<div class="error">{{ $message }}</div>@enderror
        </div>
        @include('partials.signature-pad')
        @error('signature_png')<div class="error">{{ $message }}</div>@enderror
      </div>
    @endif

    @if ($errors->has('f'))<div class="flash error">⚠️ {{ $errors->first('f') }}</div>@endif

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <button class="btn" name="action" value="draft">💾 Save answers (stay draft)</button>
      <button class="btn btn-amber" name="action" value="complete" id="btn-complete">✅ Save &amp; complete — seal it</button>
      <a class="btn btn-ghost" href="{{ route('documents.show', $document) }}">Cancel</a>
    </div>
  </form>
  @if ($requiresSig)
  <script>
    document.getElementById('btn-complete')?.addEventListener('click', function (e) {
      if (window.sigpadHasInk && !window.sigpadHasInk()) {
        e.preventDefault();
        window.sigpadError ? window.sigpadError('Draw the signer’s signature in the pad before completing.')
                           : alert('Draw the signer’s signature in the pad before completing.');
      }
    });
  </script>
  @endif
</div>
@endsection
