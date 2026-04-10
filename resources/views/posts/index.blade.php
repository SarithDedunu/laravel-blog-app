<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
</head>
<body>
    <h1>All Blog Posts</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('posts.create') }}">Add New Post</a>
    <hr>

    @forelse($posts as $post)
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>
        <p><strong>Writer:</strong> {{ $post->writer_name }}</p>
        <p><strong>Last Updated:</strong> {{ $post->updated_at }}</p>

        <a href="{{ route('posts.show', $post->id) }}">View</a>
        <a href="{{ route('posts.edit', $post->id) }}">Edit</a>

        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>

        <hr>
    @empty
        <p>No blog posts found.</p>
    @endforelse
</body>
</html>