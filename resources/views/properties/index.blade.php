<!DOCTYPE html>
<html>
<head>
    <title>Properties</title>
</head>
<body>

    <h1>Properties List</h1>

    <a href="{{ route('properties.create') }}">Create New Property</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Governorate</th>
                <th>Area</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($properties as $property)
                <tr>
                    <td>{{ $property->id }}</td>
                    <td>{{ $property->title }}</td>
                    <td>{{ $property->governorate }}</td>
                    <td>{{ $property->area }}</td>
                    <td>{{ $property->price }}</td>
                    <td>{{ $property->status }}</td>
                    <td>
                        <a href="{{ route('properties.show', $property->id) }}">Show</a>
                        |
                        <a href="{{ route('properties.edit', $property->id) }}">Edit</a>
                        |
                        <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>
