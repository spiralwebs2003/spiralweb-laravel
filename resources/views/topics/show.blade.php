@extends('layouts.app')
@section('title', 'Topic Details')
@section('heading', 'Topic Details')
@section('content')
<div class="details-head">
    <a href="{{ route('topics.index') }}" class="back-link">← Back to topics</a>
    <div class="button-row">
        <a href="{{ route('topics.edit', $topic) }}" class="button secondary">Edit</a>
        <form method="POST" action="{{ route('topics.destroy', $topic) }}" onsubmit="return confirm('Delete this topic?');">
            @csrf @method('DELETE')
            <button type="submit" class="button danger">Delete</button>
        </form>
    </div>
</div>
<div class="card detail-card">
    <div class="detail-title">
        <div><span class="eyebrow">{{ $topic->topic_code }}</span><h2>{{ $topic->topic_name }}</h2></div>
        <span class="badge {{ strtolower($topic->follow_up_priority) }}">{{ $topic->follow_up_priority }}</span>
    </div>
    <dl class="detail-grid">
        <div><dt>Category</dt><dd>{{ $topic->category }}</dd></div>
        <div><dt>Record date</dt><dd>{{ $topic->record_date->format('F d, Y') }}</dd></div>
        <div><dt>Condition</dt><dd>{{ $topic->condition }}</dd></div>
        <div><dt>Affected</dt><dd>{{ $topic->affected_percent }}%</dd></div>
        <div class="full"><dt>Record notes</dt><dd>{{ $topic->record_notes }}</dd></div>
    </dl>
</div>
@endsection
