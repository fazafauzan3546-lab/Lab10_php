<?php
// file: test_db.php
require_once __DIR__ . "/class/Database.php";

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $inserted = $db->insertUser("Dina Rahma", "dina@example.com");
    echo $inserted ? "Insert berhasil.<br>" : "Insert gagal.<br>";

    $users = $db->getAllUsers();
    echo "<pre>";
    print_r($users);
    echo "</pre>";

    $db->close();
} catch (Throwable $e) {
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8");
}