<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $filename ?? 'Sensor History Export' }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #333; border-bottom: 2px solid #10b981; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #10b981; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Riwayat Data Sensor - Meja #{{ $batch->tool_number ?? 'N/A' }}</h1>
    @if($batch)
    <p><strong>Tanaman:</strong> {{ $batch->jenis_tanaman }}</p>
    <p><strong>Tanggal Tanam:</strong> {{ $batch->tanggal_tanam ? \Carbon\Carbon::parse($batch->tanggal_tanam)->format('d/m/Y') : '-' }}</p>
    @endif
    <p><strong>Total Data:</strong> {{ $sensorData->count() }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Tanggal & Waktu</th>
                @if(in_array('ph', $sensors))<th>pH</th>@endif
                @if(in_array('tds', $sensors))<th>TDS (ppm)</th>@endif
                @if(in_array('suhu', $sensors))<th>Suhu (°C)</th>@endif
                @if(in_array('level_air', $sensors))<th>Level Air (%)</th>@endif
                @if(in_array('cahaya', $sensors))<th>Cahaya (lumens)</th>@endif
            </tr>
        </thead>
        <tbody>
            @foreach($sensorData as $row)
            <tr>
                <td>{{ $row->created_at->format('d/m/Y H:i:s') }}</td>
                @if(in_array('ph', $sensors))<td>{{ number_format($row->ph, 1) }}</td>@endif
                @if(in_array('tds', $sensors))<td>{{ number_format($row->tds, 0) }}</td>@endif
                @if(in_array('suhu', $sensors))<td>{{ number_format($row->suhu, 1) }}</td>@endif
                @if(in_array('level_air', $sensors))<td>{{ number_format($row->level_air, 0) }}</td>@endif
                @if(in_array('cahaya', $sensors))<td>{{ number_format($row->cahaya, 0) }}</td>@endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>




