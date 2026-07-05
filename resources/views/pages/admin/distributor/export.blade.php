<!DOCTYPE html>
<html>
<head>
    <title>Export Data Distributor</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid black; text-align: center; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h4 style="text-align: center;">DATA DISTRIBUTOR</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Distributor</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 0; @endphp
            @foreach ($distributors as $item)
                <tr>
                    <td>{{ ++$no }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->phone }}</td>
                    <td>{{ $item->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>