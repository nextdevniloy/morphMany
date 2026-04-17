<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1e293b;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            margin-bottom: 8px;
            background: #334155;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #475569;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 30px;
            background: #f1f5f9;
        }

        .box {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px #ddd;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .desc {
            color: #555;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>My Dashboard</h2>

    <div class="menu">
        <a href="/video">🎬 Videos</a>
        <a href="/post">📝 Posts</a>
        <a href="/comment">💬 Comments</a>
    </div>
</div>

<!-- Content -->
<div class="content">

    <h1>Welcome</h1>

    <div class="box">
        <div class="title">🎬 Videos</div>
        <div class="desc">
            এখানে তুমি সব ভিডিও, view এবং তাদের comments দেখতে পারবে।
        </div>
    </div>

    <div class="box">
        <div class="title">📝 Posts</div>
        <div class="desc">
            এখানে blog post এবং প্রতিটি  এর নিচে comments দেখা যাবে।
        </div>
    </div>

    <div class="box">
        <div class="title">💬 Comments</div>
        <div class="desc">
            এখানে সব comments একসাথে দেখা যাবে—কে কোন post বা video তে comment করেছে তা সহ।
        </div>
    </div>

</div>

</body>
</html>