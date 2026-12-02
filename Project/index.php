<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Model/Inventaris.php';
require_once __DIR__ . '/Model/InventarisItem.php';
require_once __DIR__ . '/Model/InventarisItemTable.php';
require_once __DIR__ . '/Model/InventarisTable.php';
require_once __DIR__ . '/Model/Item.php';
require_once __DIR__ . '/Model/ItemTable.php';
require_once __DIR__ . '/Model/Karakter.php';
require_once __DIR__ . '/Model/KarakterTable.php';
require_once __DIR__ . '/Model/Player.php';
require_once __DIR__ . '/Model/PlayerTable.php';
require_once __DIR__ . '/ViewModel/PlayerViewModel.php';

$mode = new PlayerTable($pdo);