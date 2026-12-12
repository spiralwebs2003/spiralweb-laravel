@extends('layouts.app')
@section('title', 'Reports')
@section('heading', 'Inspection Reports')
@section('content')
<div class="card filter-card">
    <form method="GET" action="{{ route('reports.index') }}" class="filters">
        <label>Site type
            <select name="site_type">
                <option value="">All sites</option>
                @foreach($siteTypes as $site)<option value="{{ $site }}" @selected(request('site_type') === $site)>{{ $site }}</option>@endforeach
            </select>
        </label>
        <label>Priority
            <select name="priority">
                <option value="">All priorities</option>
                @foreach($priorities as $priority)<option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>@endforeach
            </select>
        </label>
        <label>Mural code
            <select name="mural_code">
                <option value="">All murals</option>
                @foreach($muralCodes as $code)<option value="{{ $code }}" @selected(request('mural_code') === $code)>{{ $code }}</option>@endforeach
            </select>
        </label>
        <button type="submit" class="button primary">Apply Filters</button>
        <a href="{{ route('reports.index') }}" class="button secondary">Reset Filters</a>
    </form>
</div>
<div class="report-toolbar">
    <div><strong>{{ $inspections->count() }}</strong> matching inspection{{ $inspections->count() === 1 ? '' : 's' }}</div>
    <div class="button-row">
        <a class="button secondary" href="{{ route('reports.export.pdf', request()->query()) }}">Export PDF</a>
        <a class="button secondary" href="{{ route('reports.export.excel', request()->query()) }}">Export Excel</a>
    </div>
</div>
<div class="card table-card">
    <table>
        <thead><tr><th>Mural Code</th><th>Mural Name</th><th>Site Type</th><th>Inspection Date</th><th>Condition</th><th>Affected</th><th>Priority</th></tr></thead>
        <tbody>
        @forelse($inspections as $inspection)
            <tr>
                <td><strong>{{ $inspection->mural_code }}</strong></td>
                <td>{{ $inspection->mural_name }}</td>
                <td>{{ $inspection->site_type }}</td>
                <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                <td>{{ $inspection->condition }}</td>
                <td>{{ $inspection->affected_area_percent }}%</td>
                <td><span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No inspections match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
