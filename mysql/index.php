
<?php
$conn = new mysqli("localhost", "root", "", "myproject");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert Product
if (isset($_POST['save'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare(
        "INSERT INTO product (name, price, stock) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sdi", $name, $price, $stock);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// Delete Product
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// Get Products
$result = $conn->query("SELECT * FROM product ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-900 p-5 md:p-10">

<div class="max-w-4xl mx-auto bg-gray-200 rounded-xl shadow-lg p-6 md:p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Product Management
    </h2>

    <!-- Form -->
    <form method="POST" class="space-y-4">

        <input
            type="text"
            name="name"
            placeholder="Enter Name"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3"
        >

        <input
            type="number"
            name="price"
            placeholder="Enter Price"
            step="0.01"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3"
        >

        <input
            type="number"
            name="stock"
            placeholder="Enter Stock"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3"
        >

        <button
            type="submit"
            name="save"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold"
        >
            Save Product
        </button>

    </form>

    <!-- Products Table -->
    <div class="overflow-x-auto mt-8">

        <table class="w-full text-left border-collapse">

            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-4">ID</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($user = $result->fetch_assoc()): ?>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">
                        <?= htmlspecialchars($user['id']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($user['name']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($user['price']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($user['stock']) ?>
                    </td>

                    <td class="p-4 whitespace-nowrap">

                        <a
                            href="edit.php?id=<?= urlencode($user['id']) ?>"
                            class="text-blue-600 font-semibold"
                        >
                            Edit
                        </a>

                        |

                        <a
                            href="?delete=<?= urlencode($user['id']) ?>"
                            onclick="return confirm('Delete product?')"
                            class="text-red-600 font-semibold"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>     
