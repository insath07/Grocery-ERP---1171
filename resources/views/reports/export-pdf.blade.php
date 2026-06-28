<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h1 { font-size: 20px; color: #2563eb; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f172a; color: white; padding: 8px; text-align: left; }
        td { padding: 7px; border-bottom: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Generated at {{ now()->format('Y-m-d H:i') }}</p>
    <table>
        <thead><tr>@foreach($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
        <tbody>
            @foreach($rows as $row)
                <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
