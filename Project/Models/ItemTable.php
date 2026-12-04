<?php

class ItemTable
{

    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM item");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM item WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $id, string $nama_item, string $deskripsi): bool
    {
        $stmt = $this->db->prepare("INSERT INTO item (id, nama_item, deskripsi) VALUES (:id, :nama_item, :deskripsi)");
        return $stmt->execute([
            ':id' => $id,
            ':nama_item' => $nama_item,
            ':deskripsi' => $deskripsi,
        ]);
    }

    public function update(string $id, string $nama_item, string $deskripsi): bool
    {
        $stmt = $this->db->prepare("UPDATE item SET nama_item = :nama_item, deskripsi = :deskripsi WHERE id = :id");
        return $stmt->execute([
            ':nama_item' => $nama_item,
            ':deskripsi' => $deskripsi,
            ':id' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM item WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}