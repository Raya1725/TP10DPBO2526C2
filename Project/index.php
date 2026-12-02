<?php

// Configuration
require_once __DIR__ . '/config/database.php';

// Models
require_once __DIR__ . '/Model/Inventaris.php';
require_once __DIR__ . '/Model/InventarisTable.php';
require_once __DIR__ . '/Model/InventarisItem.php';
require_once __DIR__ . '/Model/InventarisItemTable.php';
require_once __DIR__ . '/Model/Item.php';
require_once __DIR__ . '/Model/ItemTable.php';
require_once __DIR__ . '/Model/Karakter.php';
require_once __DIR__ . '/Model/KarakterTable.php';
require_once __DIR__ . '/Model/Player.php';
require_once __DIR__ . '/Model/PlayerTable.php';

// ViewModels
require_once __DIR__ . '/ViewModel/InventarisViewModel.php';
require_once __DIR__ . '/ViewModel/InventarisItemViewModel.php';
require_once __DIR__ . '/ViewModel/ItemViewModel.php';
require_once __DIR__ . '/ViewModel/KarakterViewModel.php';
require_once __DIR__ . '/ViewModel/PlayerViewModel.php';

$entity = $_GET['entity'] ?? 'player';
$action = $_GET['action'] ?? 'list';


if ($entity === 'player') {
    $model = new PlayerTable($pdo);
    $vm = new PlayerViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/View/player_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/View/player_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/View/player_form.html', $id);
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
            echo $vm->renderList(__DIR__ . '/View/item_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/View/item_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/View/item_form.html', $id);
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
            echo $vm->renderList(__DIR__ . '/View/karakter_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/View/karakter_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/View/karakter_form.html', $id);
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
    $vm = new InventarisViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/View/inventaris_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/View/inventaris_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/View/inventaris_form.html', $id);
            break;
        case 'save':
            $id = trim((string) ($_POST['id'] ?? ''));
            $idPlayer = trim((string) ($_POST['id_player'] ?? ''));
            $vm->addInventaris($id, $idPlayer);
            header('Location: index.php?entity=inventaris&action=list');
            exit;
        case 'update':
            $id = trim((string) ($_GET['id'] ?? ''));
            $idPlayer = trim((string) ($_POST['id_player'] ?? ''));
            $vm->updateInventaris($id, $idPlayer);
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
    $vm = new InventarisItemViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/View/inventarisItem_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/View/inventarisItem_form.html');
            break;
        case 'edit':
            $id = $_GET['id'] ?? '';
            echo $vm->renderForm(__DIR__ . '/View/inventarisItem_form.html', $id);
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