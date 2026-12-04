<?php

// Configuration
require_once __DIR__ . '/config/database.php';

// Models
require_once __DIR__ . '/Models/Inventaris.php';
require_once __DIR__ . '/Models/InventarisTable.php';
require_once __DIR__ . '/Models/InventarisItem.php';
require_once __DIR__ . '/Models/InventarisItemTable.php';
require_once __DIR__ . '/Models/Item.php';
require_once __DIR__ . '/Models/ItemTable.php';
require_once __DIR__ . '/Models/Karakter.php';
require_once __DIR__ . '/Models/KarakterTable.php';
require_once __DIR__ . '/Models/Player.php';
require_once __DIR__ . '/Models/PlayerTable.php';

// ViewModels
require_once __DIR__ . '/ViewModels/InventarisViewModel.php';
require_once __DIR__ . '/ViewModels/InventarisItemViewModel.php';
require_once __DIR__ . '/ViewModels/ItemViewModel.php';
require_once __DIR__ . '/ViewModels/KarakterViewModel.php';
require_once __DIR__ . '/ViewModels/PlayerViewModel.php';

$entity = $_GET['entity'] ?? 'player';
$action = $_GET['action'] ?? 'list';


if ($entity === 'player') {
    $model = new PlayerTable($pdo);
    $modelKarakter = new KarakterTable($pdo);
    $vm = new PlayerViewModel($model, $modelKarakter);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/player_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/player_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/Views/player_form.html', $id);
            break;
        case 'save':
            $id = trim((string) ($_POST['id'] ?? ''));
            $namaPlayer = trim((string) ($_POST['nama_player'] ?? ''));
            $idKarakter = trim((string) ($_POST['id_karakter'] ?? ''));
            $vm->addPlayer($id, $namaPlayer, $idKarakter);
            header('Location: index.php?entity=player&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $namaPlayer = trim((string) ($_POST['nama_player'] ?? ''));
            $idKarakter = trim((string) ($_POST['id_karakter'] ?? ''));
            $vm->updatePlayer($id, $namaPlayer, $idKarakter);
            header('Location: index.php?entity=player&action=list');
            exit;
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            $vm->deletePlayer($id);
            header('Location: index.php?entity=player&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'item') {
    $model = new ItemTable($pdo);
    $vm = new ItemViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/item_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/item_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/Views/item_form.html', $id);
            break;
        case 'save':
            $id = trim((string) ($_POST['id'] ?? ''));
            $namaItem = trim((string) ($_POST['nama_item'] ?? ''));
            $tipeItem = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->addItem($id, $namaItem, $tipeItem);
            header('Location: index.php?entity=item&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $namaItem = trim((string) ($_POST['nama_item'] ?? ''));
            $tipeItem = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->updateItem($id, $namaItem, $tipeItem);
            header('Location: index.php?entity=item&action=list');
            exit;
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            $vm->deleteItem($id);
            header('Location: index.php?entity=item&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'karakter') {
    $model = new KarakterTable($pdo);
    $vm = new KarakterViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/karakter_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/karakter_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/Views/karakter_form.html', $id);
            break;
        case 'save':
            $id = trim((string) ($_POST['id'] ?? ''));
            $namaKarakter = trim((string) ($_POST['nama_karakter'] ?? ''));
            $kapasitarInventori = trim((string) ($_POST['kapasitas_inventori'] ?? ''));
            $vm->addKarakter($id, $namaKarakter, $kapasitarInventori);
            header('Location: index.php?entity=karakter&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $namaKarakter = trim((string) ($_POST['nama_karakter'] ?? ''));
            $kapasitarInventori = trim((string) ($_POST['kapasitas_inventori'] ?? ''));
            $vm->updateKarakter($id, $namaKarakter, $kapasitarInventori);
            header('Location: index.php?entity=karakter&action=list');
            exit;
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            $vm->deleteKarakter($id);
            header('Location: index.php?entity=karakter&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'inventaris') {
    $model = new InventarisTable($pdo);
    $playerModel = new PlayerTable($pdo);
    $vm = new InventarisViewModel($model, $playerModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/inventaris_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/inventaris_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/Views/inventaris_form.html', $id);
            break;
        case 'save':
            $id = trim((string) ($_POST['id'] ?? ''));
            $idPlayer = trim((string) ($_POST['id_player'] ?? ''));
            $nama_inventaris = trim((string) ($_POST['nama_inventaris'] ?? ''));
            $vm->addInventaris($id, $idPlayer, $nama_inventaris);
            header('Location: index.php?entity=inventaris&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $idPlayer = trim((string) ($_POST['id_player'] ?? ''));
            $nama_inventaris = trim((string) ($_POST['nama_inventaris'] ?? ''));
            $vm->updateInventaris($id, $idPlayer, $nama_inventaris);
            header('Location: index.php?entity=inventaris&action=list');
            exit;
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            $vm->deleteInventaris($id);
            header('Location: index.php?entity=inventaris&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'inventaris_item') {
    $model = new InventarisItemTable($pdo);
    $inventarisModel = new InventarisTable($pdo);
    $itemModel = new ItemTable($pdo);
    $vm = new InventarisItemViewModel($model, $inventarisModel, $itemModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/inventarisItem_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/inventarisItem_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/Views/inventarisItem_form.html', $id);
            break;
        case 'save':
            $idInventaris = trim((string) ($_POST['id_inventaris'] ?? ''));
            $idItem = trim((string) ($_POST['id_item'] ?? ''));
            $vm->addinventaris_item($idInventaris, $idItem);
            header('Location: index.php?entity=inventaris_item&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $idInventaris = trim((string) ($_POST['id_inventaris'] ?? ''));
            $idItem = trim((string) ($_POST['id_item'] ?? ''));
            $vm->updateinventaris_item($id, $idInventaris, $idItem);
            header('Location: index.php?entity=inventaris_item&action=list');
            exit;
        case 'delete':
            $id = trim((string) ($_GET['id'] ?? ''));
            $vm->deleteinventaris_item($id);
            header('Location: index.php?entity=inventaris_item&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
}