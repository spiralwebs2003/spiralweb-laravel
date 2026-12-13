<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#202a33}h1{font-size:18px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5df;padding:6px;text-align:left}th{background:#edf2f7}.empty{text-align:center;padding:20px}
</style></head><body>
<h1>Topic Report</h1>
<p>Generated {{ now()->format('F d, Y') }} — {{ $topics->count() }} matching records</p>
<table><thead><tr><th>Topic Code</th><th>Topic Name</th><th>Category</th><th>Record Date</th><th>Condition</th><th>Affected</th><th>Priority</th></tr></thead><tbody>
@forelse($topics as $topic)
<tr><td>{{ $topic->topic_code }}</td><td>{{ $topic->topic_name }}</td><td>{{ $topic->category }}</td><td>{{ $topic->record_date->format('Y-m-d') }}</td><td>{{ $topic->condition }}</td><td>{{ $topic->affected_percent }}%</td><td>{{ $topic->follow_up_priority }}</td></tr>
@empty<tr><td colspan="7" class="empty">No topics match the selected filters.</td></tr>@endforelse
</tbody></table>
</body></html>
