<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Blog Post</h1>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title', $post->title) }}"><br><br>

        <label>Content:</label><br>
        <textarea name="content">{{ old('content', $post->content) }}</textarea><br><br>

        <label>Writer Name:</label><br>
        <input type="text" name="writer_name" value="{{ old('writer_name', $post->writer_name) }}"><br><br>

        <button type="submit">Update Post</button>
    </form>

    <br>
    <a href="{{ route('posts.index') }}">Back</a>
</body>
</html>