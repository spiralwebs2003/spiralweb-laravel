<div class="form-grid">
    <label>Mural code
        <input type="text" name="mural_code" value="{{ old('mural_code', $inspection->mural_code ?? '') }}" placeholder="MUR-001" required>
        @error('mural_code')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Mural name
        <input type="text" name="mural_name" value="{{ old('mural_name', $inspection->mural_name ?? '') }}" required>
        @error('mural_name')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Site type
        <select name="site_type" required>
            <option value="">Select site type</option>
            @foreach($siteTypes as $site)
                <option value="{{ $site }}" @selected(old('site_type', $inspection->site_type ?? '') === $site)>{{ $site }}</option>
            @endforeach
        </select>
        @error('site_type')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Inspection date
        <input type="date" name="inspection_date" value="{{ old('inspection_date', isset($inspection) ? $inspection->inspection_date->format('Y-m-d') : '') }}" max="{{ now()->format('Y-m-d') }}" required>
        @error('inspection_date')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Condition
        <select name="condition" required>
            <option value="">Select condition</option>
            @foreach($conditions as $condition)
                <option value="{{ $condition }}" @selected(old('condition', $inspection->condition ?? '') === $condition)>{{ $condition }}</option>
            @endforeach
        </select>
        @error('condition')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>Affected area (%)
        <input type="number" name="affected_area_percent" min="0" max="100" value="{{ old('affected_area_percent', $inspection->affected_area_percent ?? '') }}" required>
        @error('affected_area_percent')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label class="full">Inspection notes
        <textarea name="inspection_notes" rows="5" required>{{ old('inspection_notes', $inspection->inspection_notes ?? '') }}</textarea>
        @error('inspection_notes')<small class="field-error">{{ $message }}</small>@enderror
    </label>
</div>
