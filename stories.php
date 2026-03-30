<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Blog</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        body {
            background: #f3e8ff;
        }
        .blog-header {
            background: #6f42c1;
            color: #fff;
            padding: 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
        }
        .blog-post {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(111,66,193,0.08);
            margin-bottom: 2rem;
            padding: 2rem;
            border-left: 5px solid #a370f7;
        }
        .blog-post-title {
            color: #6f42c1;
        }
        .blog-post-meta {
            color: #a370f7;
            font-size: 0.9rem;
        }
        .footer {
            background: #6f42c1;
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 3rem;
        }
        a {
            color: #6f42c1;
            text-decoration: underline;
        }
        a:hover {
            color: #a370f7;
        }
    </style>
</head>
<body>
    <header class="blog-header">
        <h1>My Blog</h1>
        <div style="position: absolute; top: 24px; left: 24px;">
            <a href="user_dashboard.php" class="btn btn-outline-light btn-lg shadow-sm" style="border-radius: 30px; font-weight: 500; padding: 0.5rem 1.5rem;">
            &#8592; Home
            </a>
        </div>
        <p class="lead">Stories, thoughts, and ideas.</p>
    </header>
    <main class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <!-- Blog Post 1 -->
                <div class="blog-post">
                    <h2 class="blog-post-title">Welcome to My Blog</h2>
                    <p class="blog-post-meta">June 10, 2024 by <a href="#">Rahul</a></p>
                    <p>This is a sample blog post. You can write your stories, share your thoughts, and connect with your readers here. Use Bootstrap to make your blog look modern and responsive!</p>
                </div>
                <!-- Blog Post 2 -->
                <div class="blog-post">
                    <h2 class="blog-post-title">Another Story</h2>
                    <p class="blog-post-meta">June 9, 2024 by <a href="#">Rahul</a></p>
                    <p>Here's another example post. You can add as many posts as you like. Style them with Bootstrap and custom CSS for a unique look.</p>
                </div>
            </div>
        </div>
    </main>
    <footer class="footer">
        &copy; 2024 My Blog. All rights reserved.
    </footer>
    <!-- Bootstrap JS CDN (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

