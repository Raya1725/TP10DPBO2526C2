<?php

class KarakterTable
{

    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM karakter");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM karakter WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $id, string $nama_karakter, int $kapasitas): bool
    {
        $stmt = $this->db->prepare("INSERT INTO karakter (id, nama_karakter, kapasitas) VALUES (:id, :nama_karakter, :kapasitas)");
        return $stmt->execute([
            ':id' => $id,
            ':nama_karakter' => $nama_karakter,
            ':kapasitas' => $kapasitas,
        ]);
    }

    public function update(string $id, string $nama_karakter, int $kapasitas): bool
    {
        $stmt = $this->db->prepare("UPDATE FROM karakter SET nama_karakter = :nama_karakter, kapasitas = :kapasitas WHERE id = :id");
        return $stmt->execute([
            ':nama_karakter' => $nama_karakter,
            ':kapasitas' => $kapasitas,
            ':id' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM karakter WHERE id = :id");
        return $stmt->execute([
            ':id' => $id
        ]);
    }
}