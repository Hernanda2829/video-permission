<!DOCTYPE html>
<html>
<head>
    <title>Edit Video</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<h2>Edit Video</h2>

<form action="{{ route('admin.videos.update', $video->id) }}" method="POST" class="w-50">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $video->title }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Video URL (YouTube embed link)</label>
        <input type="text" name="url" value="{{ $video->url }}" class="form-control" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
