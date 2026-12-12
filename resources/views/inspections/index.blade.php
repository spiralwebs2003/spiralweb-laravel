@extends('layouts.app')
@section('title', 'Inspections')
@section('heading', 'Mural Inspections')
@section('content')
<div class="page-actions">
    <form method="GET" class="search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search mural code or name">
        <button type="submit" class="button secondary">Search</button>
    </form>
    <a href="{{ route('inspections.create') }}" class="button primary">+ Add Inspection</a>
</div>
<div class="card table-card">
    <table>
        <thead><tr><th>Mural</th><th>Site</th><th>Inspection Date</th><th>Condition</th><th>Affected</th><th>Priority</th><th></th></tr></thead>
        <tbody>
        @forelse($inspections as $inspection)
            <tr>
                <td><strong>{{ $inspection->mural_code }}</strong><span class="subtext">{{ $inspection->mural_name }}</span></td>
                <td>{{ $inspection->site_type }}</td>
                <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                <td>{{ $inspection->condition }}</td>
                <td>{{ $inspection->affected_area_percent }}%</td>
                <td><span class="badge {{ strtolower($inspection->follow_up_priority) }}">{{ $inspection->follow_up_priority }}</span></td>
                <td class="actions"><a href="{{ route('inspections.show', $inspection) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No inspections match your search.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $inspections->links() }}</div>
@endsection
