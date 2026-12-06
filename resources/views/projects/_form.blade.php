@php($p = $project ?? null)

@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Judul
    <input type="text" name="title" maxlength="200" value="{{ old('title', $p?->title) }}" required>
</label>

<label>Deskripsi
    <textarea name="description" maxlength="5000" required>{{ old('description', $p?->description) }}</textarea>
</label>

<label>Kategori
    <input type="text" name="category" maxlength="50" value="{{ old('category', $p?->category) }}" placeholder="Web, Mobile, Desain, Data, AI..." required>
</label>

<div class="row">
    <div>
        <label>Budget minimum (Rp)
            <input type="number" name="budget_min" min="0" value="{{ old('budget_min', $p?->budget_min) }}" required>
        </label>
    </div>
    <div>
        <label>Budget maksimum (Rp)
            <input type="number" name="budget_max" min="0" value="{{ old('budget_max', $p?->budget_max) }}" required>
        </label>
    </div>
    <div>
        <label>Batas lelang
            <input type="date" name="deadline" value="{{ old('deadline', $p?->deadline?->format('Y-m-d')) }}" required>
        </label>
    </div>
</div>
