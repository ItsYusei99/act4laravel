<!DOCTYPE html>
<html>
<head>
    <title>Universes</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>All Universes</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name (Code)</th>
                <th>Company</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody>
            @foreach($universes as $universe)
                <tr>
                    <td>{{ $universe->id }}</td>
                    <td>{{ $universe->universe_code }}</td> 
                    <td>{{ $universe->company }}</td>
                    <td>{{ $universe->age }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>