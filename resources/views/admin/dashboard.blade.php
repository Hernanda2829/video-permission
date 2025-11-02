<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width: 250px; height: 100vh">
        <h4 class="text-center mb-4">Admin Panel</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
            <li class="nav-item mb-2"><a href="{{ route('admin.users.index') }}" class="nav-link text-white">Customers</a></li>
            <li class="nav-item mb-2"><a href="{{ route('admin.videos.index') }}" class="nav-link text-white">Videos</a></li>
            <li class="nav-item mb-2"><a href="/admin/requests" class="nav-link text-white">Video Requests</a></li>
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, {{ auth()->user()->name }}</p>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Total Customers</h5>
                    <h3>{{ \App\Models\User::where('role','customer')->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Total Videos</h5>
                    <h3>{{ \App\Models\Video::count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Pending Requests</h5>
                    <h3>{{ \App\Models\VideoRequest::where('status','pending')->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Manage Customers</a>
            <a href="{{ route('admin.videos.index') }}" class="btn btn-success">Manage Videos</a>
            <a href="/admin/requests" class="btn btn-warning">Review Requests</a>
        </div>
    </div>
</div>

</body>
</html>
