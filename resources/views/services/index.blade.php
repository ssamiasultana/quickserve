@extends('layouts.main')

@section('title', 'Service Management')

@section('content')
    <h2>Available Services</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a class="btn" href="{{ route('services.create') }}">+ Add New Service</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Base Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        @forelse ($services as $service)
        <tr>
            <td>{{ $service->id }}</td>
            <td>{{ $service->name }}</td>
            <td>{{ $service->description }}</td>
            <td>{{ $service->base_price }}</td>
            <td>{{ ucfirst($service->status) }}</td>
            <td>
                <a class="btn" href="{{ route('services.edit', $service->id) }}">Edit</a>
                <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn" type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No services available.</td>
        </tr>
        @endforelse
    </table>
@endsection
