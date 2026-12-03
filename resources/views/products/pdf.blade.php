<!DOCTYPE html><html><head><meta charset="utf-8"><style>body{font-family:sans-serif} table{width:100%;border-collapse:collapse} th,td{border:1px solid #333;padding:8px;text-align:left} th{background:#800000; color:#fff}</style></head>
<body>
<h2>Laporan Data Product</h2><p>PT XIN LIANG INDONESIA - Sablon & Print | Tanggal: {{ date('d-m-Y') }}</p>
<table><thead><tr><th>No</th><th>Title</th><th>Description</th><th>Status</th></tr></thead>
<tbody>@foreach($products as $i=>$p)<tr><td>{{ $i+1 }}</td><td>{{ $p->title }}</td><td>{{ $p->description }}</td><td>{{ $p->status }}</td></tr>@endforeach</tbody></table>
<p>Total: {{ $products->count() }} Product</p>
</body></html>