<?php
class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";   
    private $password = ""; 
    private $database = "db_maroon_furniture";

    public function __construct() {
        try {
            $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->db->connect_error) { die("Koneksi Gagal: " . $this->db->connect_error); }
            $this->createTable();
        } catch (Exception $e) { die("Kesalahan Database: " . $e->getMessage()); }
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS produk (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_produk VARCHAR(100) NOT NULL,
            stok INT NOT NULL,
            kategori VARCHAR(50) NOT NULL
        )";
        $this->db->query($sql);
    }

    public function insert($nama, $stok, $kat) {
        $stmt = $this->db->prepare("INSERT INTO produk (nama_produk, stok, kategori) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $nama, $stok, $kat);
        return $stmt->execute();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM produk ORDER BY id DESC");
    }

    public function getById($id) {
        $id = intval($id);
        return $this->db->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc();
    }

    public function update($id, $nama, $stok, $kat) {
        $stmt = $this->db->prepare("UPDATE produk SET nama_produk=?, stok=?, kategori=? WHERE id=?");
        $stmt->bind_param("sisi", $nama, $stok, $kat, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM produk WHERE id=$id");
    }
}
?>