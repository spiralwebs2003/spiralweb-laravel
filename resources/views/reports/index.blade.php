@extends('layouts.app')
@section('title', 'Reports')
@section('heading', 'Topic Reports')
@section('content')
<div class="card filter-card">
    <form method="GET" action="{{ route('reports.index') }}" class="filters">
        <label>Category
            <select name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach
            </select>
        </label>
        <label>Priority
            <select name="priority">
                <option value="">All priorities</option>
                @foreach($priorities as $priority)<option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>@endforeach
            </select>
        </label>
        <label>Topic code
            <select name="topic_code">
                <option value="">All topics</option>
                @foreach($topicCodes as $code)<option value="{{ $code }}" @selected(request('topic_code') === $code)>{{ $code }}</option>@endforeach
            </select>
        </label>
        <button type="submit" class="button primary">Apply Filters</button>
        <a href="{{ route('reports.index') }}" class="button secondary">Reset Filters</a>
    </form>
</div>
<div class="report-toolbar">
    <div><strong>{{ $topics->count() }}</strong> matching topic{{ $topics->count() === 1 ? '' : 's' }}</div>
    <div class="button-row">
        <a class="button secondary" href="{{ route('reports.export.pdf', request()->query()) }}">Export PDF</a>
        <a class="button secondary" href="{{ route('reports.export.excel', request()->query()) }}">Export Excel</a>
    </div>
</div>
<div class="card filter-card">
    <div class="page-actions">
        <div>
            <strong>Import topics</strong>
            <div class="subtext">Upload .xlsx, .xls, or .csv files.</div>
        </div>
        <a class="button secondary" href="{{ route('reports.import.template') }}">Download Template</a>
    </div>
    <form method="POST" action="{{ route('reports.import') }}" enctype="multipart/form-data" class="search">
        @csrf
        <input type="file" name="import_file" accept=".xlsx,.xls,.csv" required>
        <button type="submit" class="button primary">Import File</button>
    </form>
    @error('import_file')<small class="field-error">{{ $message }}</small>@enderror
</div>
<div class="card table-card">
    <table>
        <thead><tr><th>Topic Code</th><th>Topic Name</th><th>Category</th><th>Record Date</th><th>Condition</th><th>Affected</th><th>Priority</th></tr></thead>
        <tbody>
        @forelse($topics as $topic)
            <tr>
                <td><strong>{{ $topic->topic_code }}</strong></td>
                <td>{{ $topic->topic_name }}</td>
                <td>{{ $topic->category }}</td>
                <td>{{ $topic->record_date->format('M d, Y') }}</td>
                <td>{{ $topic->condition }}</td>
                <td>{{ $topic->affected_percent }}%</td>
                <td><span class="badge {{ strtolower($topic->follow_up_priority) }}">{{ $topic->follow_up_priority }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No topics match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
