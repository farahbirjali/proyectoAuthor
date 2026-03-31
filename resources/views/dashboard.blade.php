<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Blog Manager</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        h1 { color: #333; margin-bottom: 20px; }
        h2 { color: #555; margin: 30px 0 10px; border-bottom: 2px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 20px; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th { background: #333; color: white; padding: 12px; text-align: left; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .draft     { background: #fff3cd; color: #856404; }
        .published { background: #d4edda; color: #155724; }
        .cancelled { background: #f8d7da; color: #721c24; }
        .empty { text-align: center; color: #999; padding: 20px; }
    </style>
</head>
<body>

<h1>📚 Blog Manager</h1>

{{-- AUTHORS --}}
<h2>✍️ Authors ({{ count($authors) }})</h2>
@if(count($authors) > 0)
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Date of Birth</th>
        </tr>
    </thead>
    <tbody>
        @foreach($authors as $author)
        <tr>
            <td><small>{{ $author['id'] }}</small></td>
            <td>{{ $author['first_name'] }}</td>
            <td>{{ $author['last_name'] }}</td>
            <td>{{ $author['date_of_birth'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p class="empty">No hay authors todavía.</p>
@endif

{{-- POSTS --}}
<h2>📝 Posts ({{ count($posts) }})</h2>
@if(count($posts) > 0)
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Description</th>
            <th>Status</th>
            <th>Author ID</th>
            <th>Comments</th>
            <th>Publish Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
        <tr>
            <td><small>{{ $post['id'] }}</small></td>
            <td>{{ $post['subject'] }}</td>
            <td>{{ $post['description'] }}</td>
            <td><span class="badge {{ $post['status'] }}">{{ $post['status'] }}</span></td>
            <td><small>{{ $post['author_id'] }}</small></td>
            <td>{{ $post['num_of_comments'] }}</td>
            <td>{{ $post['publish_date'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p class="empty">No hay posts todavía.</p>
@endif

{{-- COMMENTS --}}
<h2>💬 Comments ({{ count($comments) }})</h2>
@if(count($comments) > 0)
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Status</th>
            <th>Author ID</th>
            <th>Post ID</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comments as $comment)
        <tr>
            <td><small>{{ $comment['id'] }}</small></td>
            <td>{{ $comment['description'] }}</td>
            <td><span class="badge {{ $comment['status'] }}">{{ $comment['status'] }}</span></td>
            <td><small>{{ $comment['author_id'] }}</small></td>
            <td><small>{{ $comment['post_id'] }}</small></td>
            <td>{{ $comment['comment_date'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p class="empty">No hay comments todavía.</p>
@endif

</body>
</html>
