<?php

declare(strict_types=1);

/**
 * Entity model representing a row in the `player` table,
 * including the 1-to-1 foreign key reference `id_karakter`.
 */
class Player
{
    private const MAX_VARCHAR_LENGTH = 100;

    private string $id;
    private string $nama_player;
    private string $id_karakter;

    /**
     * Initializes a Player instance and enforces database schema constraints.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id          Primary key identifier (max 100 chars).
     * @param string $nama_player Player display name (max 100 chars).
     * @param string $id_karakter Unique foreign key referencing `karakter.id` (max 100 chars).
     * @throws \InvalidArgumentException If any required field is empty or exceeds 100 characters.
     */
    public function __construct(string $id, string $nama_player, string $id_karakter)
    {
        $this->setId($id);
        $this->setNamaPlayer($nama_player);
        $this->setIdKarakter($id_karakter);
    }

    /**
     * Retrieves the player's primary key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Retrieves the player's display name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getNamaPlayer(): string
    {
        return $this->nama_player;
    }

    /**
     * Retrieves the associated character's foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getIdKarakter(): string
    {
        return $this->id_karakter;
    }

    /**
     * Sets the player's primary key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id
     * @return void
     * @throws \InvalidArgumentException If $id is blank or exceeds 100 characters.
     */
    public function setId(string $id): void
    {
        $this->validateVarchar($id, 'id');
        $this->id = $id;
    }

    /**
     * Sets the player's display name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $nama_player
     * @return void
     * @throws \InvalidArgumentException If $nama_player is blank or exceeds 100 characters.
     */
    public function setNamaPlayer(string $nama_player): void
    {
        $this->validateVarchar($nama_player, 'nama_player');
        $this->nama_player = $nama_player;
    }

    /**
     * Sets the associated character's foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id_karakter
     * @return void
     * @throws \InvalidArgumentException If $id_karakter is blank or exceeds 100 characters.
     */
    public function setIdKarakter(string $id_karakter): void
    {
        $this->validateVarchar($id_karakter, 'id_karakter');
        $this->id_karakter = $id_karakter;
    }

    /**
     * Ensures required VARCHAR(100) values are non-empty and within column length limits.
     *
     * @param string $value
     * @param string $fieldName
     * @return void
     * @throws \InvalidArgumentException
     */
    private function validateVarchar(string $value, string $fieldName): void
    {
        if (trim($value) === '') {
            throw new \InvalidArgumentException("{$fieldName} cannot be empty.");
        }

        if (mb_strlen($value) > self::MAX_VARCHAR_LENGTH) {
            throw new \InvalidArgumentException(
                "{$fieldName} cannot exceed " . self::MAX_VARCHAR_LENGTH . ' characters.'
            );
        }
    }
}