@php($c = $course ?? null)

<div class="mb-3">
    <label for="name" class="form-label">Course name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $c?->name) }}" class="form-control @error('name') is-invalid @enderror">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $c?->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="duration" class="form-label">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $c?->duration) }}" class="form-control @error('duration') is-invalid @enderror">
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="fee" class="form-label">Fee</label>
        <input type="number" step="0.01" min="0" id="fee" name="fee" value="{{ old('fee', $c?->fee) }}" class="form-control @error('fee') is-invalid @enderror">
        @error('fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="difficulty" class="form-label">Difficulty</label>
        <select id="difficulty" name="difficulty" class="form-select @error('difficulty') is-invalid @enderror">
            <option value="">Select...</option>
            @foreach (\App\Models\Course::DIFFICULTIES as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $c?->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-check mb-3">
    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
        @checked(old('is_active', $c?->is_active ?? true))>
    <label for="is_active" class="form-check-label">Currently offered</label>
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
