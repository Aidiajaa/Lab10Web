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
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // --- Method CRUD untuk tabel data_barang (Bagian 10) ---
    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssddis", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar = null)
    {
        if (!empty($gambar)) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?"
            );
            $stmt->bind_param("ssddisi", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ? WHERE id_barang = ?"
            );
            $stmt->bind_param("ssddii", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- Method dari Latihan 3 ---
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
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
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getAllArticles()
    {
        $sql = "SELECT id, judul, isi FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ss", $judul, $isi);
        if ($stmt->execute()) {
            $insertId = $stmt->insert_id;
            $stmt->close();
            return $insertId;
        }
        $stmt->close();
        return false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function countArticles($keyword = '')
    {
        $like = '%' . $keyword . '%';
        $sql = "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $total = (int) $result->fetch_assoc()['total'];
        $stmt->close();

        return $total;
    }

    public function getArticlesPaginated($keyword = '', $limit = 10, $offset = 0)
    {
        $like = '%' . $keyword . '%';
        $sql = "SELECT id, judul, isi
                FROM artikel
                WHERE judul LIKE ?
                ORDER BY id DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $like, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();

        return $items;
    }
}
?>