@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning">
        Edit User
    </div>

    <div class="card-body">

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" value="{{ $user->price }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>

    </div>
</div>

@endsection
