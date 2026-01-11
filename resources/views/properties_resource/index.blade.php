<h1>Resource Properties ✅</h1>

<a href="{{ route('properties-resource.create') }}">Create New</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Actions</th>
    </tr>

    @foreach($properties as $property)
        <tr>
            <td>{{ $property->id }}</td>
            <td>{{ $property->title }}</td>
            <td>
                <a href="{{ route('properties-resource.show', $property->id) }}">Show</a> |
                <a href="{{ route('properties-resource.edit', $property->id) }}">Edit</a> |

                <form action="{{ route('properties-resource.destroy', $property->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
