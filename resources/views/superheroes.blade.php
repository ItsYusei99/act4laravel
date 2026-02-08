<!DOCTYPE html>
<html>
<head>
    <title>Superheroes</title>
    <style>
        table { width: 60%; border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>All Superheroes</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hero Name</th>
                <th>Real Name</th>
                <th>Gender</th>
                <th>Universe ID</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superheroes as $hero)
                <tr>
                    <td>{{ $hero->id }}</td>
                    <td>{{ $hero->name }}</td>
                    <td>{{ $hero->real_name }}</td>
                    <td>{{ $hero->gender }}</td>
                    <td>{{ $hero->id_universe }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>