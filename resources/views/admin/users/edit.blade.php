<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<h2>Edit Customer</h2>
<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="w-50">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>

    <div class="mb-3">
        <label>New Password (optional)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
