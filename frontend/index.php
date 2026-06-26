<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة التوريدات والاستحواذات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة التوريدات والاستحواذات</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً بكم</h2>
            <p>منصة إدارة التوريدات والاستحواذات</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات عامة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد التوريدات</h3>
                    <p id="orders-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الاستحواذات</h3>
                    <p id="purchases-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المواد</h3>
                    <p id="materials-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none">
                <li class="mb-2">
                    <a href="orders.php" class="text-emerald-600 hover:text-teal-500">توريدات</a>
                </li>
                <li class="mb-2">
                    <a href="purchases.php" class="text-emerald-600 hover:text-teal-500">استحواذات</a>
                </li>
                <li class="mb-2">
                    <a href="materials.php" class="text-emerald-600 hover:text-teal-500">مواد</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('orders-count').textContent = data.orders_count;
                document.getElementById('purchases-count').textContent = data.purchases_count;
                document.getElementById('materials-count').textContent = data.materials_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you need to have a backend API set up to handle the API calls. 

This code uses Tailwind CSS for styling and Glassmorphism effect. The stats data is fetched dynamically via JavaScript API calls from the backend files. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. 

Remember to adjust the API endpoint and backend setup according to your project requirements.