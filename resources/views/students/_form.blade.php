@php $s = $student ?? null; @endphp
<div>
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $s->name ?? '') }}">
    @error('name') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $s->email ?? '') }}">
    @error('email') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $s->phone ?? '') }}">
    @error('phone') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Address</label>
    <input type="text" name="address" value="{{ old('address', $s->address ?? '') }}">
    @error('address') <div style="color:red">{{ $message }}</div> @enderror
</div>
<div>
    <label>Date of Birth</label>
    <input type="date" name="date_of_birth"
        value="{{ old('date_of_birth', $s?->date_of_birth?->format('Y-m-d') ?? '') }}">
    @error('date_of_birth') <div style="color:red">{{ $message }}</div> @enderror
</div>
