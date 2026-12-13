<div class="form-grid">
    <label>Topic code
        <input type="text" name="topic_code" value="{{ old('topic_code', $topic->topic_code ?? '') }}" placeholder="TOP-001" required>
        @error('topic_code')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Topic name
        <input type="text" name="topic_name" value="{{ old('topic_name', $topic->topic_name ?? '') }}" required>
        @error('topic_name')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Category
        <select name="category" required>
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $topic->category ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Record date
        <input type="date" name="record_date" value="{{ old('record_date', isset($topic) ? $topic->record_date->format('Y-m-d') : '') }}" max="{{ now()->format('Y-m-d') }}" required>
        @error('record_date')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Condition
        <select name="condition" required>
            <option value="">Select condition</option>
            @foreach($conditions as $condition)
                <option value="{{ $condition }}" @selected(old('condition', $topic->condition ?? '') === $condition)>{{ $condition }}</option>
            @endforeach
        </select>
        @error('condition')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Affected (%)
        <input type="number" name="affected_percent" min="0" max="100" value="{{ old('affected_percent', $topic->affected_percent ?? '') }}" required>
        @error('affected_percent')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label class="full">Record notes
        <textarea name="record_notes" rows="5" required>{{ old('record_notes', $topic->record_notes ?? '') }}</textarea>
        @error('record_notes')<small class="field-error">{{ $message }}</small>@enderror
    </label>
</div>
