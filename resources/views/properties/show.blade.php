<!DOCTYPE html>
<html>
<head>
    <title>Show Property</title>
</head>
<body>

<h1>Property Details</h1>

<p><strong>ID:</strong> {{ $property->id }}</p>
<p><strong>Title:</strong> {{ $property->title }}</p>
<p><strong>Governorate:</strong> {{ $property->governorate }}</p>
<p><strong>Area:</strong> {{ $property->area }}</p>
<p><strong>Price:</strong> {{ $property->price }}</p>
<p><strong>Status:</strong> {{ $property->status }}</p>
<p><strong>Description:</strong> {{ $property->description }}</p>

<p><a href="{{ route('properties.index') }}">Back</a></p>

</body>
</html>
