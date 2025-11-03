<!DOCTYPE html>
<html>
<head>
    <title>Edit Service</title>
</head>
<body>
    <h2>Edit Service</h2>

    <form action="{{ route('services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ $service->name }}" required><br><br>

        <label>Description:</label>
        <textarea name="description">{{ $service->description }}</textarea><br><br>

        <label>Base Price:</label>
        <input type="number" name="base_price" value="{{ $service->base_price }}" step="0.01"><br><br>

        <label>Status:</label>
        <select name="status">
            <option value="active" {{ $service->status == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $service->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
