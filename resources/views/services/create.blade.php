<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
</head>
<body>
    <h2>Add New Service</h2>

    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Description:</label>
        <textarea name="description"></textarea><br><br>

        <label>Base Price:</label>
        <input type="number" name="base_price" step="0.01"><br><br>

        <label>Status:</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select><br><br>

        <button type="submit">Add Service</button>
    </form>
</body>
</html>
