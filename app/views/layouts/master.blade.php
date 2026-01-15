<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Workshop 8 - Student CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f6f8fa; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; border: 1px solid #e1e4e8; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        header { padding: 16px 24px; border-bottom: 1px solid #e1e4e8; display:flex; justify-content:space-between; align-items:center; }
        header h1 { margin: 0; font-size: 20px; }
        main { padding: 24px; }
        a.button, button { display:inline-block; padding:8px 12px; background:#2d7ef7; color:#fff; text-decoration:none; border:none; border-radius:6px; cursor:pointer; }
        a.button.secondary { background:#6a737d; }
        table { width:100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 12px; border-bottom: 1px solid #e1e4e8; text-align:left; }
        th { background:#f0f3f6; }
        form.inline { display:inline; }
        .actions a { margin-right:8px; }
        .field { margin-bottom:12px; }
        .field label { display:block; margin-bottom:6px; font-weight:bold; }
        .field input { width:100%; padding:8px; border:1px solid #ccd0d5; border-radius:4px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management</h1>
            <nav>
                <a href="?page=index" class="button secondary">Home</a>
                <a href="?page=create" class="button">Add Student</a>
            </nav>
        </header>
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>