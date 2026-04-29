<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Homework - User Info</title>
</head>
<body class="bg-light p-5">
    <div class="container shadow-sm p-4 bg-white rounded">
        <h2 class="text-primary border-bottom pb-2">User Info</h2>
        <div class="mb-4 mt-3">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>

        <h3 class="text-secondary mt-5">User Trucks</h3>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Truck Name</th>
                    <th>Number Plate</th>
                    <th>Purchase Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->trucks as $truck)
                <tr>
                    <td>{{ $truck->id }}</td>
                    <td>{{ $truck->truck_name }}</td>
                    <td>{{ $truck->number_plate }}</td>
                    <td>{{ $truck->purchase_date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>