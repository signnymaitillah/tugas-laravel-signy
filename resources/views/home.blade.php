<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Home Us</h1>
    <p>{{ $nama }} ({{ $role }})</p>
    <p>Welcome to the Home Page</p>
    <ul>
        @foreach ($products as $key => $item)
        <li>{{ $item }}</li>
        @endforeach
    </ul>
</body>
</html>
