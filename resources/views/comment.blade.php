<!DOCTYPE html>
<html>
<head>
    <title>All Comments</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* Top bar */
        .topbar {
            background: #0f172a;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar a {
            background: #3b82f6;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        /* Container */
        .container {
            padding: 25px;
        }

        /* Card */
        .card {
            background: white;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-left: 4px solid #3b82f6;
        }

        .comment-text {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .meta {
            font-size: 13px;
            color: #6b7280;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 12px;
            border-radius: 20px;
            color: white;
            margin-left: 5px;
        }

        .post {
            background: #f59e0b;
        }

        .video {
            background: #10b981;
        }
    </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <h2>💬 All Comments</h2>

    <a href="/">⬅ Dashboard</a>
</div>

<!-- CONTENT -->
<div class="container">

@foreach($comments as $comment)

    <div class="card">

        <!-- Comment Text -->
        <div class="comment-text">
            {{ $comment->detail }}
        </div>

        <!-- Meta Info -->
        <div class="meta">
            On:

            @if($comment->commentable_type == 'App\\Models\\Post')
                <span class="badge post">Post</span>
                <b>{{ $comment->commentable->title ?? 'Deleted Post' }}</b>

            @elseif($comment->commentable_type == 'App\\Models\\Video')
                <span class="badge video">Video</span>
                <b>{{ $comment->commentable->title ?? 'Deleted Video' }}</b>

            @else
                <span class="badge">Unknown</span>
            @endif

        </div>

    </div>

@endforeach

</div>

</body>
</html>