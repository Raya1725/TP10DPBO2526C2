<?php

class PlayerTable
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM player');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM player WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $id, string $nama_player, string $id_karakter): bool
    {
        $stmt = $this->db->prepare('INSERT INTO player (id, nama_player, id_karakter) VALUES (:id, :nama_player, :id_karakter)');
        return $stmt->execute([
            ':id' => $id,
            ':nama_player' => $nama_player,
            ':id_karakter' => $id_karakter,
        ]);
    }

    public function update(string $id, string $nama_player, string $id_karakter): bool
    {
        $stmt = $this->db->prepare('UPDATE player SET nama_player = :nama_player, id_karakter = :id_karakter WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':nama_player' => $nama_player,
            ':id_karakter' => $id_karakter,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM player WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}