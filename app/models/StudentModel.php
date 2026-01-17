<?php
require_once __DIR__ . '/../core/Database.php';

class StudentModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /* ========== LIST ========== */
    public function all() {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ========== SEARCH (full_name | email) ========== */
    public function search($q) {
        $sql = "SELECT * FROM students WHERE full_name LIKE :q OR email LIKE :q ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':q' => "%{$q}%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ========== CREATE ========== */
    public function create($data) {
        $sql = "INSERT INTO students (code, full_name, email, dob)
                VALUES (:code, :full_name, :email, :dob)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':code' => $data['code'],
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':dob' => $data['dob']
        ]);
    }

    /* ========== UPDATE ========== */
    public function update($id, $data) {
        $sql = "UPDATE students
                SET code = :code,
                    full_name = :full_name,
                    email = :email,
                    dob = :dob
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':code' => $data['code'],
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':dob' => $data['dob'],
            ':id' => $id
        ]);

        return $stmt->rowCount(); // số dòng bị ảnh hưởng
    }

    /* ========== DELETE ========== */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
