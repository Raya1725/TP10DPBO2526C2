<?php

declare(strict_types=1);

/**
 * Junction entity model representing a row in the `inventaris_item` table
 * with a composite primary key (`id_inventaris`, `id_item`).
 */
class InventarisItem
{
    private const MAX_VARCHAR_LENGTH = 100;

    private string $id;
    private string $id_inventaris;
    private string $id_item;

    /**
     * Initializes an InventarisItem junction instance and enforces schema constraints.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id_inventaris Foreign key referencing `inventaris.id` (max 100 chars).
     * @param string $id_item       Foreign key referencing `item.id` (max 100 chars).
     * @throws \InvalidArgumentException If any required field is empty or exceeds 100 characters.
     */
    public function __construct(string $id, string $id_inventaris, string $id_item)
    {
        $this->setId($id);
        $this->setIdInventaris($id_inventaris);
        $this->setIdItem($id_item);
    }

    /**
     * Retrieves the inventory foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getIdInventaris(): string
    {
        return $this->id_inventaris;
    }

    /**
     * Retrieves the item foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @return string
     */
    public function getIdItem(): string
    {
        return $this->id_item;
    }

    public function getId()
    {
        return $this->id;
    }

    /**
     * Sets the inventory foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id_inventaris
     * @return void
     * @throws \InvalidArgumentException If $id_inventaris is blank or exceeds 100 characters.
     */
    public function setIdInventaris(string $id_inventaris): void
    {
        $this->validateVarchar($id_inventaris, 'id_inventaris');
        $this->id_inventaris = $id_inventaris;
    }

    /**
     * Sets the item foreign key identifier.
     *
     * Time Complexity: O(1)
     * Space Complexity: O(1)
     *
     * @param string $id_item
     * @return void
     * @throws \InvalidArgumentException If $id_item is blank or exceeds 100 characters.
     */
    public function setIdItem(string $id_item): void
    {
        $this->validateVarchar($id_item, 'id_item');
        $this->id_item = $id_item;
    }

    public function setId(string $id): void
    {
        $this->validateVarchar($id, 'id');
        $this->id = $id;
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