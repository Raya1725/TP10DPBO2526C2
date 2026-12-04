<?php

declare(strict_types=1);

/**
 * Entity model representing a row in the `inventaris` table,
 * enforcing a 1-to-1 ownership link to `player`.
 */
class Inventaris
{
    private const MAX_VARCHAR_LENGTH = 100;

    private string $id;
    private string $id_player;
    private string $nama_inventaris;

    /**
     * Initializes an Inventaris instance and enforces database schema constraints.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id        Primary key identifier (max 100 chars).
     * @param string $id_player Unique foreign key referencing `player.id` (max 100 chars).
     * @throws \InvalidArgumentException If any required field is empty or exceeds 100 characters.
     */
    public function __construct(string $id, string $id_player, string $nama_inventaris)
    {
        $this->setId($id);
        $this->setIdPlayer($id_player);
        $this->setNamaInventaris($nama_inventaris);
    }

    /**
     * Retrieves the inventory's primary key identifier.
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
     * Retrieves the owning player's foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getIdPlayer(): string
    {
        return $this->id_player;
    }

    public function getNamaInventaris()
    {
        return $this->nama_inventaris;
    }

    /**
     * Sets the inventory's primary key identifier.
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
     * Sets the owning player's foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id_player
     * @return void
     * @throws \InvalidArgumentException If $id_player is blank or exceeds 100 characters.
     */
    public function setIdPlayer(string $id_player): void
    {
        $this->validateVarchar($id_player, 'id_player');
        $this->id_player = $id_player;
    }

    public function setNamaInventaris(string $nama_inventaris): void
    {
        $this->validateVarchar($nama_inventaris, 'nama_inventaris');
        $this->nama_inventaris = $nama_inventaris;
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