<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#202a33}h1{font-size:18px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5df;padding:6px;text-align:left}th{background:#edf2f7}.empty{text-align:center;padding:20px}
</style></head><body>
<h1>Public Mural Inspection Report</h1>
<p>Generated {{ now()->format('F d, Y') }} — {{ $inspections->count() }} matching records</p>
<table><thead><tr><th>Mural Code</th><th>Mural Name</th><th>Site Type</th><th>Inspection Date</th><th>Condition</th><th>Affected</th><th>Priority</th></tr></thead><tbody>
@forelse($inspections as $inspection)
<tr><td>{{ $inspection->mural_code }}</td><td>{{ $inspection->mural_name }}</td><td>{{ $inspection->site_type }}</td><td>{{ $inspection->inspection_date->format('Y-m-d') }}</td><td>{{ $inspection->condition }}</td><td>{{ $inspection->affected_area_percent }}%</td><td>{{ $inspection->follow_up_priority }}</td></tr>
@empty<tr><td colspan="7" class="empty">No inspections match the selected filters.</td></tr>@endforelse
</tbody></table>
</body></html>
