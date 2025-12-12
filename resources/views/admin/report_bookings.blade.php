<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align:center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f1f1f1;
            font-weight: bold;
            border: 1px solid #000;
            padding: 6px;
        }
        td {
            border: 1px solid #000;
            padding: 6px;
        }
    </style>
</head>
<body>

<h2>Laporan Reservasi</h2>

<table>
    <thead>
        <tr>
            <th>User</th>
            <th>Service</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Payment</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $b)
        <tr>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->service->name }}</td>
            <td>{{ $b->date }}</td>
            <td>{{ $b->time }}</td>
            <td>{{ $b->status }}</td>
            <td>{{ $b->payment_status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
