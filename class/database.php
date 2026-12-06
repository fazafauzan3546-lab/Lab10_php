<?php
// file: class/Database.php

class Database
{
    protected mysqli $conn;

    public function __construct()
    {
        require __DIR__ . "/../config.php";
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query(string $sql): mysqli_result|bool
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers(): array
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser(string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function updateUser(int $id, string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $email, $id);
        return $stmt->execute();
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close(): void
    {
        $this->conn->close();
    }
}