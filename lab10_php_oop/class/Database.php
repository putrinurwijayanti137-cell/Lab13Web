<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan MySQL.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getAllArticles()
    {
        $result = $this->conn->query("SELECT id, judul, isi, created_at FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticle($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        if (!$stmt->execute()) {
            throw new RuntimeException("Artikel gagal disimpan.");
        }
        return (int) $stmt->insert_id;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }


    public function getArticlesPaginated($page = 1, $perPage = 5, $keyword = "")
    {
        $page = max(1, (int) $page);
        $perPage = max(1, min(50, (int) $perPage));
        $offset = ($page - 1) * $perPage;
        $keyword = trim((string) $keyword);
        $like = "%" . $keyword . "%";

        if ($keyword !== "") {
            $countStmt = $this->conn->prepare(
                "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?"
            );
            $countStmt->bind_param("ss", $like, $like);
            $countStmt->execute();
            $total = (int) $countStmt->get_result()->fetch_assoc()["total"];

            $stmt = $this->conn->prepare(
                "SELECT id, judul, isi, created_at FROM artikel
                 WHERE judul LIKE ? OR isi LIKE ?
                 ORDER BY id DESC LIMIT ? OFFSET ?"
            );
            $stmt->bind_param("ssii", $like, $like, $perPage, $offset);
        } else {
            $totalResult = $this->conn->query("SELECT COUNT(*) AS total FROM artikel");
            $total = (int) $totalResult->fetch_assoc()["total"];
            $stmt = $this->conn->prepare(
                "SELECT id, judul, isi, created_at FROM artikel
                 ORDER BY id DESC LIMIT ? OFFSET ?"
            );
            $stmt->bind_param("ii", $perPage, $offset);
        }

        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return [
            "items" => $rows,
            "total" => $total,
            "page" => $page,
            "per_page" => $perPage,
            "total_pages" => max(1, (int) ceil($total / $perPage))
        ];
    }

    public function close()
    {
        $this->conn->close();
    }
}
