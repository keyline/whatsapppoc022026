@extends('layouts.app')

@section('title', 'User List')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        All Users
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Price</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>₹ {{ $user->amount }}</td>
                    <td>
                        {{-- <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a> --}}
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection
