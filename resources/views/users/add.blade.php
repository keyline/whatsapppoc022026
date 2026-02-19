@extends('layouts.app')

@section('title', 'Add User')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        Add User
    </div>

    <div class="card-body">

        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Amount</label>
                <input type="number" name="amount" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Save</button>
        </form>

    </div>
</div>

@endsection
