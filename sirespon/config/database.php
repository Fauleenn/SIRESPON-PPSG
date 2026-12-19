<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Database
{
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "sirespon";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Menampilkan semua data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    // Mengambil satu data berdasarkan kondisi
    public function get($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE "
             . implode(" AND ", $condition) . " LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetch();
    }

    // Menghitung data berdasarkan kondisi
    public function countWhere($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) FROM `$tabel` WHERE "
             . implode(" AND ", $condition);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchColumn();
    }

    // Menambahkan data
    public function insert($tabel, $data = [])
    {
        $columns = array_keys($data);
        $columnString = implode(", ", array_map(
            fn($column) => "`$column`", $columns
        ));

        $placeholders = implode(", ", array_fill(0, count($data), "?"));

        $sql = "INSERT INTO `$tabel` ($columnString)
                VALUES ($placeholders)";

        $query = $this->db->prepare($sql);

        return $query->execute(array_values($data));
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        $set = [];
        $values = [];

        foreach ($setvals as $key => $value) {
            $set[] = "`$key` = ?";
            $values[] = $value;
        }

        $where = [];

        foreach ($condition as $key => $value) {
            $where[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "UPDATE `$tabel` SET " . implode(", ", $set)
             . " WHERE " . implode(" AND ", $where);

        $query = $this->db->prepare($sql);

        return $query->execute($values);
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "DELETE FROM `$tabel` WHERE "
             . implode(" AND ", $condition);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    public function sql($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);

        return $query->fetchAll();
    }

    public function beginTransaction()
    {
        return $this->db->beginTransaction();
    }

    public function commit()
    {
        return $this->db->commit();
    }

    public function rollback()
    {
        return $this->db->rollBack();
    }
}
?>