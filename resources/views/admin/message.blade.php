@extends('layouts.adminheader')

@section('content')
<div class="container mt-4">
    <h2>Contact Messages</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($messages as $msg)
                <tr>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->subject }}</td>
                    <td>{{ $msg->message }}</td>
                    <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <!-- Formulaire de suppression -->
                        <form action="{{ route('messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No messages found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $messages->links() }}
</div>
@endsection
