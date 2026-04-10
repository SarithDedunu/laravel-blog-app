<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Add New Blog Post</h1>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title') }}"><br><br>

        <label>Content:</label><br>
        <textarea name="content">{{ old('content') }}</textarea><br><br>

        <label>Writer Name:</label><br>
        <input type="text" name="writer_name" value="{{ old('writer_name') }}"><br><br>

        <button type="submit">Save Post</button>
    </form>

    <br>
    <a href="{{ route('posts.index') }}">Back</a>
</body>
</html>