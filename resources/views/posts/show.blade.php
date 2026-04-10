<!DOCTYPE html>
<html>
<head>
    <title>View Post</title>
</head>
<body>
    <h1>{{ $post->title }}</h1>

    <p>{{ $post->content }}</p>
    <p><strong>Writer:</strong> {{ $post->writer_name }}</p>
    <p><strong>Last Updated:</strong> {{ $post->updated_at }}</p>

    <a href="{{ route('posts.index') }}">Back to Home</a>
</body>
</html>