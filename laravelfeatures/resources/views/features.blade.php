<!DOCTYPE html>
<html>
<head>
    <title>Laravel Features</title>
</head>
<body>
    <p><a href="/features">Features</a></p>
    <h1>Laravel Features</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Feature Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($features as $feature)
            <tr>
                <td>{{ $feature->id }}</td>
                <td>{{ $feature->name }}</td>
                <td>{{ $feature->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>©2025 Web Development Technologies - Midterm Exam</p>
</body>
</html>