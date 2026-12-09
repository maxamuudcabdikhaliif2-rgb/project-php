<?php
$conn = new mysqli("localhost", "root", "", "testing");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert user
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// Delete user
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// Get users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Users CRUD</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen p-5 md:p-10">

<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-6 md:p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Users Management
    </h2>

    <!-- Form -->
    <form method="POST" class="space-y-4">

        <input
            type="text"
            name="name"
            placeholder="Enter Name"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
        >

        <input
            type="email"
            name="email"
            placeholder="Enter Email"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
        >

        <button
            type="submit"
            name="save"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition cursor-pointer"
        >
            Save User
        </button>

    </form>

    <!-- Users Table -->
    <div class="overflow-x-auto mt-8">

        <table class="w-full text-left border-collapse">

            <thead>
                <tr class="bg-blue-600 text-white">
                    <th class="p-4">ID</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($user = $result->fetch_assoc()): ?>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">
                        <?= $user['id'] ?>
                    </td>

                    <td class="p-4 font-medium text-gray-700">
                        <?= htmlspecialchars($user['name']) ?>
                    </td>

                    <td class="p-4 text-gray-600">
                        <?= htmlspecialchars($user['email']) ?>
                    </td>

                    <td class="p-4 whitespace-nowrap">

                        <a
                            href="edit.php?id=<?= $user['id'] ?>"
                            class="text-blue-600 hover:text-blue-800 font-semibold"
                        >
                            Edit
                        </a>

                        <span class="text-gray-400 mx-2">|</span>

                        <a
                            href="?delete=<?= $user['id'] ?>"
                            onclick="return confirm('Delete user?')"
                            class="text-red-600 hover:text-red-800 font-semibold"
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
