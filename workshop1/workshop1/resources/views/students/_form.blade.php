@php($s = $student ?? null)

<div class="mb-3">
    <label for="name" class="form-label">Full name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $s?->name) }}" class="form-control @error('name') is-invalid @enderror">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $s?->email) }}" class="form-control @error('email') is-invalid @enderror">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Phone</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $s?->phone) }}" class="form-control @error('phone') is-invalid @enderror">
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Address</label>
    <input type="text" id="address" name="address" value="{{ old('address', $s?->address) }}" class="form-control @error('address') is-invalid @enderror">
    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="date_of_birth" class="form-label">Date of birth</label>
    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $s?->date_of_birth?->format('Y-m-d')) }}" class="form-control @error('date_of_birth') is-invalid @enderror">
    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
