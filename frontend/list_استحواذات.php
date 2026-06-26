**list_استحواذات.php**

<?php
// Session validation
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
    <title>استحواذات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-lg font-bold">الرئيسية</a>
                <div class="flex items-center">
                    <p class="mr-2">مرحباً, <?php echo $_SESSION['username']; ?></p>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">تسجيل الخروج</a>
                </div>
            </nav>
        </header>
        <main class="bg-white shadow-md p-4 rounded-lg">
            <h2 class="text-lg font-bold mb-4">قائمة استحواذات</h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_استحواذات.php'">إضافة جديد</button>
                <div class="flex items-center">
                    <input type="search" id="search" class="w-full py-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
                    <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
                </div>
            </div>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 px-4 py-2">الاسم</th>
                        <th class="border border-gray-400 px-4 py-2">العمل</th>
                        <th class="border border-gray-400 px-4 py-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = fetchRecords();
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td class="border border-gray-400 px-4 py-2"><?php echo $record['name']; ?></td>
                            <td class="border border-gray-400 px-4 py-2"><?php echo $record['job']; ?></td>
                            <td class="border border-gray-400 px-4 py-2">
                                <a href="edit_استحواذات.php?id=<?php echo $record['id']; ?>" class="text-blue-600 hover:text-blue-800">تعديل</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        // Search function
        function searchRecords() {
            const searchValue = document.getElementById('search').value;
            fetchRecords(searchValue);
        }

        // Fetch records from backend
        function fetchRecords(searchValue = '') {
            const url = '../backend/استحواذات.php';
            const params = new URLSearchParams({
                search: searchValue,
            });
            const response = fetch(`${url}?${params.toString()}`, {
                method: 'GET',
            });
            return response.json();
        }

        // Delete record
        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                fetch(`../backend/استحواذات.php?id=${id}`, {
                    method: 'DELETE',
                })
                .then(() => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    fetchRecords().then((data) => {
                        data.forEach((record) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${record.name}</td>
                                <td>${record.job}</td>
                                <td>
                                    <a href="edit_استحواذات.php?id=${record.id}">تعديل</a>
                                    <button onclick="deleteRecord(${record.id})">حذف</button>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    });
                });
            }
        }
    </script>
</body>
</html>

<?php
// Function to fetch records from backend
function fetchRecords($search = '') {
    $url = '../backend/استحواذات.php';
    $params = array(
        'search' => $search,
    );
    $response = json_decode(file_get_contents($url . '?' . http_build_query($params)), true);
    return $response;
}
?>


**backend/استحواذات.php**

<?php
// Fetch records from database
$records = array(
    array(
        'id' => 1,
        'name' => 'اسم السجل 1',
        'job' => 'وظيفة السجل 1',
    ),
    array(
        'id' => 2,
        'name' => 'اسم السجل 2',
        'job' => 'وظيفة السجل 2',
    ),
    // Add more records here...
);

// Search functionality
$search = $_GET['search'] ?? '';
$filteredRecords = array_filter($records, function ($record) use ($search) {
    return strpos($record['name'], $search) !== false || strpos($record['job'], $search) !== false;
});

// Output records in JSON format
header('Content-Type: application/json');
echo json_encode($filteredRecords);

// Delete record
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Delete record from database
    // ...
    echo json_encode(array('message' => 'Record deleted successfully'));
}
?>

Note: This code assumes that you have a database setup and a backend script (`backend/استحواذات.php`) that fetches records from the database and handles search and delete functionality. You'll need to modify the code to fit your specific database schema and backend implementation.