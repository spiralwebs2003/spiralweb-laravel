@extends('layouts.app')
@section('title', 'Topics')
@section('heading', 'Topics')
@section('content')
<div class="page-actions">
    <form method="GET" class="search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search topic code or name">
        <button type="submit" class="button secondary">Search</button>
    </form>
    <a href="{{ route('topics.create') }}" class="button primary">+ Add Topic</a>
</div>
<div class="card table-card">
    <table>
        <thead><tr><th>Topic</th><th>Category</th><th>Record Date</th><th>Condition</th><th>Affected</th><th>Priority</th><th></th></tr></thead>
        <tbody>
        @forelse($topics as $topic)
            <tr>
                <td><strong>{{ $topic->topic_code }}</strong><span class="subtext">{{ $topic->topic_name }}</span></td>
                <td>{{ $topic->category }}</td>
                <td>{{ $topic->record_date->format('M d, Y') }}</td>
                <td>{{ $topic->condition }}</td>
                <td>{{ $topic->affected_percent }}%</td>
                <td><span class="badge {{ strtolower($topic->follow_up_priority) }}">{{ $topic->follow_up_priority }}</span></td>
                <td class="actions"><a href="{{ route('topics.show', $topic) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No topics match your search.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $topics->links() }}</div>
@endsection
