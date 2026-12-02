<?php

declare(strict_types=1);

/**
 * Entity model representing a row in the `item` table.
 */
class Item
{
    private const MAX_VARCHAR_LENGTH = 100;

    private string $id;
    private string $nama_item;
    private ?string $deskripsi;

    /**
     * Initializes an Item instance and enforces database schema constraints.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string      $id        Primary key identifier (max 100 chars).
     * @param string      $nama_item Display name of the item (max 100 chars).
     * @param string|null $deskripsi Optional item description (nullable in DB).
     * @throws \InvalidArgumentException If required fields are empty or exceed 100 characters.
     */
    public function __construct(string $id, string $nama_item, ?string $deskripsi = null)
    {
        $this->setId($id);
        $this->setNamaItem($nama_item);
        $this->setDeskripsi($deskripsi);
    }

    /**
     * Retrieves the item's primary key identifier.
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
     * Retrieves the item's name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getNamaItem(): string
    {
        return $this->nama_item;
    }

    /**
     * Retrieves the item's description, or null if none is set.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string|null
     */
    public function getDeskripsi(): ?string
    {
        return $this->deskripsi;
    }

    /**
     * Sets the item's primary key identifier.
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
     * Sets the item's name.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $nama_item
     * @return void
     * @throws \InvalidArgumentException If $nama_item is blank or exceeds 100 characters.
     */
    public function setNamaItem(string $nama_item): void
    {
        $this->validateVarchar($nama_item, 'nama_item');
        $this->nama_item = $nama_item;
    }

    /**
     * Sets the item's description.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string|null $deskripsi
     * @return void
     */
    public function setDeskripsi(?string $deskripsi): void
    {
        $this->deskripsi = $deskripsi;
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