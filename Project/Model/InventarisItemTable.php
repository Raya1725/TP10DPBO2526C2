<?php

class InventarisItemTable
{

    public function __construct(private PDO $db)
    {

    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM inventaris_item");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM inventaris_item WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $id, string $id_inventaris, string $id_item): bool
    {
        $stmt = $this->db->prepare("INSERT INTO inventaris_item (id, id_inventaris, id_item) VALUES (id, :id_inventaris, :id_item)");
        return $stmt->execute([
            ':id' => $id,
            ':id_inventaris' => $id_inventaris,
            ':id_item' => $id_item,
        ]);
    }

    public function update(string $id, string $id_inventaris, $id_item): bool
    {
        $stmt = $this->db->prepare("UPDATE inventaris_item SET id_inventaris = :id_inventaris, id_item = :id_item WHERE id = :id");
        return $stmt->execute([
            ':id_inventaris' => $id_inventaris,
            ':id_item' => $id_item,
            ':id' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM inventaris_item WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
        ]);
    }

}