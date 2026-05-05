<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .header, .footer {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Preventive Maintenance Form</h2>
    </div>

    <table>
        <tr>
            <th>Tanggal</th>
            <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Nama User</th>
            <td>{{ $data->user }}</td>
        </tr>
        <tr>
            <th>Site/Departemen</th>
            <td>{{ $data->departemen }}</td>
        </tr>
        <tr>
            <th>Computer Name</th>
            <td>{{ $data->computer_name }}</td>
        </tr>
        <tr>
            <th>IP Address</th>
            <td>{{ $data->ip_address }}</td>
        </tr>
        <tr>
            <th>Start Time</th>
            <td>{{ $data->start_time }}</td>
        </tr>
        <tr>
            <th>End Time</th>
            <td>{{ $data->end_time }}</td>
        </tr>
        <tr>
            <th>Merk</th>
            <td>{{ $data->merk }}</td>
        </tr>
        <tr>
            <th>Model</th>
            <td>{{ $data->model }}</td>
        </tr>
        <tr>
            <th>S/N</th>
            <td>{{ $data->sn }}</td>
        </tr>
        <tr>
            <th>Processor</th>
            <td>{{ $data->processor }}</td>
        </tr>
        <tr>
            <th>Memory</th>
            <td>{{ $data->memory_size }}</td>
        </tr>
        <tr>
            <th>Harddisk</th>
            <td>{{ $data->harddisk_size }}</td>
        </tr>
        <tr>
            <th>Monitor Merk</th>
            <td>{{ $data->monitor_merk }}</td>
        </tr>
        <tr>
            <th>Monitor Model</th>
            <td>{{ $data->monitor_model }}</td>
        </tr>
        <tr>
            <th>Remarks</th>
            <td>{{ $data->keterangan }}</td>
        </tr>
        <!-- Add more rows as needed -->
    </table>

    <div class="footer">
        <p>Generated on: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
    </div>
</body>
</html>
