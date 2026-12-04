<?php

class inventarisViewModel
{

    public function __construct(private inventarisTable $model, private PlayerTable $playerModel)
    {
    }
    public function renderList(string $viewPath): string
    {
        $inventaris = $this->model->getAll();
        $rowsHtml = '';

        foreach ($inventaris as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $nama_inventaris = $this->escape((string) $elemen['nama_inventaris']);
            $id_player = $this->escape((string) $elemen['id_player']);

            $rowsHtml .= "<tr>
                <td>{$nama_inventaris}</td>
                <td>{$id_player}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=inventaris&action=edit&id={$id}\">edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=inventaris&action=delete&id={$id}\" onclick=\"return confirm('yakin mau hapus inventaris ini?');\">hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = "Daftar inventaris";

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{inventarisRows}}' => $rowsHtml ?: '<tr><td colspan="3">Data Kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?string $id = null): string
    {
        $inventaris = $id !== null ? $this->model->getById($id) : null;
        $player = $this->playerModel->getAll();
        $isEdit = $inventaris !== null;

        $formTitle = $isEdit ? 'Edit inventaris' : 'Tambah inventaris';
        $formAction = $isEdit
            ? 'index.php?entity=inventaris&action=update&id=' . $inventaris['id']
            : 'index.php?entity=inventaris&action=save';
        $id_player = $isEdit ? $this->escape((string) $inventaris['id_player']) : '';
        $nama_inventaris = $isEdit ? $this->escape((string) $inventaris['nama_inventaris']) : '';
        $idNew = $isEdit ? $this->escape((string) $inventaris['id']) : '';
        $opsiPlayer = '<option value="">Pilih Player</option>';
        $idhiden = $isEdit ? $this->escape((string) "hidden") : '';
        foreach ($player as $p) {
            $optionId = $this->escape((string) $p['id']);
            $optionNama = $this->escape((string) $p['nama_player']);
            $selected = $optionId === $id_player ? 'selected' : '';
            $opsiPlayer .= '<option value="' . $optionId . '" ' . $selected . '>' . $optionNama . '</option>';
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_inventaris}}' => $nama_inventaris,
            '{{id_player}}' => $id_player,
            '{{id}}' => $idNew,
            '{{opsi_player}}' => $opsiPlayer,
            '{{id_hidden}}' => $idhiden,
        ]);
    }

    public function addinventaris(string $id, string $id_player, string $nama_inventaris): bool
    {
        return $this->model->create($id, $id_player, $nama_inventaris);
    }

    public function updateinventaris(string $id, string $id_player, $nama_inventaris): bool
    {
        return $this->model->update($id, $id_player, $nama_inventaris);
    }

    public function deleteinventaris(string $id): bool
    {
        return $this->model->delete($id);
    }

    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}