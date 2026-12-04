<?php

class InventarisTable
{

    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM inventaris");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM inventaris WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $id, string $id_player, string $nama_inventaris): bool
    {
        $stmt = $this->db->prepare("INSERT INTO inventaris (id, id_player, nama_inventaris) VALUES (:id, :id_player, :nama_inventaris)");
        return $stmt->execute([
            ':id' => $id,
            ':id_player' => $id_player,
            ':nama_inventaris' => $nama_inventaris,
        ]);
    }

    public function update(string $id, string $id_player, $nama_inventaris): bool
    {
        $stmt = $this->db->prepare("UPDATE inventaris SET id_player = :id_player, nama_inventaris = :nama_inventaris WHERE id = :id");
        return $stmt->execute([
            ':id_player' => $id_player,
            ':nama_inventaris' => $nama_inventaris,
            ':id' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM inventaris WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}