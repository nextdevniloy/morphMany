<!DOCTYPE html>
<html>
<head>
    <title>Posts Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* Top bar */
        .topbar {
            background: #111827;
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
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .post-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .post-desc {
            color: #374151;
            margin-bottom: 10px;
        }

        /* Comments */
        .comments {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }

        .comment-box {
            background: #f9fafb;
            padding: 8px;
            margin-top: 8px;
            border-radius: 5px;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            background: #f59e0b;
            color: white;
            padding: 3px 8px;
            font-size: 12px;
            border-radius: 20px;
            margin-left: 5px;
        }

        .muted {
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <h2>📝 Posts Panel</h2>

    <!-- Dashboard Button -->
    <a href="/">⬅ Dashboard</a>
</div>

<!-- CONTENT -->
<div class="container">

@foreach($posts as $post)

    <div class="card">

        <!-- Title -->
        <div class="post-title">
            {{ $post->title }}
            <span class="badge">MorphMany</span>
        </div>

        <!-- Description -->
        <div class="post-desc">
            {{ $post->description }}
        </div>

        <!-- Comments -->
        <div class="comments">
            <h4>💬 Comments</h4>

            @forelse($post->comments as $comment)
                <div class="comment-box">
                    {{ $comment->detail }}

                    <div class="muted">
                        via {{ class_basename($comment->commentable_type) }}
                        (ID: {{ $comment->commentable_id }})
                    </div>
                </div>
            @empty
                <p class="muted">No comments yet.</p>
            @endforelse

        </div>

    </div>

@endforeach

</div>

</body>
</html>