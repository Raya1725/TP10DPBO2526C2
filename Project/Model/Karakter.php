<?php

declare(strict_types=1);

/**
 * Entity model representing a row in the `karakter` table.
 * Foreign key `id_player` was removed because `player` owns the 1-to-1 reference.
 */
class Karakter
{
    private const MAX_VARCHAR_LENGTH = 100;
    private const MIN_KAPASITAS = 0;

    private string $id;
    private string $nama_karakter;
    private int $kapasitas;

    /**
     * Initializes a Karakter instance and enforces database schema constraints.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id            Primary key identifier (max 100 chars).
     * @param string $nama_karakter Character name (max 100 chars).
     * @param int    $kapasitas     Inventory capacity (must be >= 0).
     * @throws \InvalidArgumentException If strings are invalid or capacity is negative.
     */
    public function __construct(string $id, string $nama_karakter, int $kapasitas)
    {
        $this->setId($id);
        $this->setNamaKarakter($nama_karakter);
        $this->setKapasitas($kapasitas);
    }

    /**
     * Retrieves the character's primary key identifier.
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
     * Retrieves the character's name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getNamaKarakter(): string
    {
        return $this->nama_karakter;
    }

    /**
     * Retrieves the character's capacity as an integer (fixed from string return type).
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return int
     */
    public function getKapasitas(): int
    {
        return $this->kapasitas;
    }

    /**
     * Sets the character's primary key identifier.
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
     * Sets the character's name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $nama_karakter
     * @return void
     * @throws \InvalidArgumentException If $nama_karakter is blank or exceeds 100 characters.
     */
    public function setNamaKarakter(string $nama_karakter): void
    {
        $this->validateVarchar($nama_karakter, 'nama_karakter');
        $this->nama_karakter = $nama_karakter;
    }

    /**
     * Sets the character's capacity, matching the database CHECK (kapasitas >= 0) constraint.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param int $kapasitas
     * @return void
     * @throws \InvalidArgumentException If $kapasitas is less than 0.
     */
    public function setKapasitas(int $kapasitas): void
    {
        if ($kapasitas < self::MIN_KAPASITAS) {
            throw new \InvalidArgumentException('kapasitas cannot be negative.');
        }

        $this->kapasitas = $kapasitas;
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