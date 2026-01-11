<!DOCTYPE html>
<html>
<head>
    <title>Edit Property</title>
</head>
<body>

<h1>Edit Property</h1>

<form action="{{ route('properties.update', $property->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $property->title) }}">
    </div>

    <div>
        <label>Governorate</label>
        <input type="text" name="governorate" value="{{ old('governorate', $property->governorate) }}">
    </div>

    <div>
        <label>Area</label>
        <input type="text" name="area" value="{{ old('area', $property->area) }}">
    </div>

    <div>
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $property->price) }}">
    </div>

    <div>
        <label>Status</label>
        <select name="status">
            <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>available</option>
            <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>sold</option>
        </select>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description', $property->description) }}</textarea>
    </div>

    <button type="submit">Update</button>
</form>

<p><a href="{{ route('properties.index') }}">Back</a></p>

</body>
</html>
