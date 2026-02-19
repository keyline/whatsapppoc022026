<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">User Manager</a>

        <div>
            <a href="{{ route('users.list') }}" class="btn btn-light btn-sm">All Users</a>
            <a href="{{ route('users.add') }}" class="btn btn-warning btn-sm">Add User</a>
        </div>
    </div>
</nav>
