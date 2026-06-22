<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إلكترونية للتعليم عن بعد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحباً <?php echo $_SESSION['username']; ?></h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div class="glass p-4 rounded">
                <h2 class="text-2xl font-bold">طلاب</h2>
                <p id="students-count" class="text-xl">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-2xl font-bold">مدرسون</h2>
                <p id="teachers-count" class="text-xl">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-2xl font-bold">دورات</h2>
                <p id="courses-count" class="text-xl">0</p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-2xl font-bold">مناهج</h2>
                <p id="curricula-count" class="text-xl">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <a href="students.php" class="glass p-4 rounded text-center">
                <h2 class="text-2xl font-bold">إدارة الطلاب</h2>
            </a>
            <a href="teachers.php" class="glass p-4 rounded text-center">
                <h2 class="text-2xl font-bold">إدارة المدرسون</h2>
            </a>
            <a href="courses.php" class="glass p-4 rounded text-center">
                <h2 class="text-2xl font-bold">إدارة الدورات</h2>
            </a>
            <a href="curricula.php" class="glass p-4 rounded text-center">
                <h2 class="text-2xl font-bold">إدارة المناهج</h2>
            </a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/students-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('students-count').innerHTML = data.count);

        fetch('api/teachers-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('teachers-count').innerHTML = data.count);

        fetch('api/courses-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('courses-count').innerHTML = data.count);

        fetch('api/curricula-count.php')
            .then(response => response.json())
            .then(data => document.getElementById('curricula-count').innerHTML = data.count);
    </script>
</body>
</html>