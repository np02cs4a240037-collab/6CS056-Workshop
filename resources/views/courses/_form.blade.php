@php $c = $course ?? null; @endphp
<div>
    <label>Title</label>
    <input type="text" name="title" value="{{ old('title', $c->title ?? '') }}">
    @error('title') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Code</label>
    <input type="text" name="code" value="{{ old('code', $c->code ?? '') }}">
    @error('code') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Description</label>
    <textarea name="description">{{ old('description', $c->description ?? '') }}</textarea>
    @error('description') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Credits</label>
    <input type="number" name="credits" value="{{ old('credits', $c->credits ?? 0) }}">
    @error('credits') <div style="color:red">{{ $message }}</div> @enderror
</div>
