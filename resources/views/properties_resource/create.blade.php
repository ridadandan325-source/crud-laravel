<!DOCTYPE html>
<html>
<head>
    <title>Create Property</title>
</head>
<body>

<h1>Create Property</h1>

<form action="{{ route('properties.store') }}" method="POST">
    @csrf

    <div>
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
    </div>

    <div>
        <label>Governorate</label>
        <input type="text" name="governorate" value="{{ old('governorate') }}">
    </div>

    <div>
        <label>Area</label>
        <input type="text" name="area" value="{{ old('area') }}">
    </div>

    <div>
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}">
    </div>

    <div>
        <label>Status</label>
        <select name="status">
            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>available</option>
            <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>sold</option>
        </select>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
    </div>

    <button type="submit">Save</button>
</form>

<p><a href="{{ route('properties.index') }}">Back</a></p>

</body>
</html>
