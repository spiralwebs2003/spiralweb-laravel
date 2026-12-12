@extends('layouts.app')
@section('title', 'Inspection Details')
@section('heading', 'Inspection Details')
@section('content')
<div class="details-head">
    <a href="{{ route('inspections.index') }}" class="back-link">← Back to inspections</a>
    <div class="button-row">
        <a href="{{ route('inspections.edit', $inspection) }}" class="button secondary">Edit</a>
        <form method="POST" action="{{ route('inspections.destroy', $inspection) }}" onsubmit="return confirm('Delete this inspection?');">
            @csrf @method('DELETE')
            <button type="submit" class="button danger">Delete</button>
        </form>
    </div>
</div>
<div class="card detail-card">
    <div class="detail-title">
        <div><span class="eyebrow">{{ $inspection->mural_code }}</span><h2>{{ $inspection->mural_name }}</h2></div>
        <span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span>
    </div>
    <dl class="detail-grid">
        <div><dt>Site type</dt><dd>{{ $inspection->site_type }}</dd></div>
        <div><dt>Inspection date</dt><dd>{{ $inspection->inspection_date->format('F d, Y') }}</dd></div>
        <div><dt>Condition</dt><dd>{{ $inspection->condition }}</dd></div>
        <div><dt>Affected area</dt><dd>{{ $inspection->affected_area_percent }}%</dd></div>
        <div class="full"><dt>Inspection notes</dt><dd>{{ $inspection->inspection_notes }}</dd></div>
    </dl>
</div>
@endsection
