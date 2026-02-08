<!DOCTYPE html>
<html>
<head>
    <title>Superpowers</title>
    <style>
        table { width: 60%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>All Superpowers</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superpowers as $power)
                <tr>
                    <td>{{ $power->id }}</td>
                    <td>{{ $power->name }}</td>
                    <td>{{ $power->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>