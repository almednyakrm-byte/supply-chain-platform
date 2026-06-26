**create_مواد.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../config/db.php';
require_once '../functions/functions.php';

$mod_slug = 'مواد';
$list_page = 'list_' . $mod_slug . '.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($description)) {
        $errors[] = 'Description is required';
    }

    if (empty($price)) {
        $errors[] = 'Price is required';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO $mod_slug (name, description, price) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $description, $price]);

        if ($stmt->rowCount() > 0) {
            header('Location: ' . $list_page);
            exit;
        } else {
            $errors[] = 'Failed to create record';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة جديد</h2>
        <form id="create-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">سعر</label>
                <input type="number" id="price" name="price" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">حفظ</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/مواد.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = '<?php echo $list_page; ?>';
                        } else {
                            alert('Failed to create record');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**backend/مواد.php**

<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);

    $sql = "INSERT INTO مواد (name, description, price) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $description, $price]);

    if ($stmt->rowCount() > 0) {
        echo 'success';
    } else {
        echo 'Failed to create record';
    }
}