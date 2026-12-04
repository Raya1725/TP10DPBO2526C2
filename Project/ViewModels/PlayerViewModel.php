<?php

class PlayerViewModel
{
    public function __construct(private PlayerTable $model, private KarakterTable $karakterModel)
    {
    }
    public function renderList(string $viewPath): string
    {
        $player = $this->model->getAll();
        $rowsHtml = '';

        foreach ($player as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $nama_player = $this->escape((string) $elemen['nama_player']);
            $id_karakter = $this->escape((string) $elemen['id_karakter']);

            $rowsHtml .= "<tr>
                <td>{$nama_player}</td>
                <td>{$id_karakter}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=player&action=edit&id={$id}\">edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=player&action=delete&id={$id}\" onclick=\"return confirm('yakin mau hapus player ini?');\">hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = "Daftar Player";

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{playerRows}}' => $rowsHtml ?: '<tr><td colspan="3">Data Kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?string $id = null): string
    {
        $player = $id !== null ? $this->model->getById($id) : null;
        $karakter = $this->karakterModel->getAll();
        $isEdit = $player !== null;

        $formTitle = $isEdit ? 'Edit player' : 'Tambah player';
        $formAction = $isEdit
            ? 'index.php?entity=player&action=update&id=' . $player['id']
            : 'index.php?entity=player&action=save';
        $namaPlayer = $isEdit ? $this->escape((string) $player['nama_player']) : '';
        $idKarakter = $isEdit ? $this->escape((string) $player['id_karakter']) : '';
        $idNew = $isEdit ? $this->escape((string) $player['id']) : '';
        $idhiden = $isEdit ? $this->escape((string) "hidden") : '';
        $opsiKarakter = '<option value="">Pilih Karakter</option>';
        foreach ($karakter as $k) {
            $optionId = $this->escape((string) $k['id']);
            $optionNama = $this->escape((string) $k['nama_karakter']);
            $selected = $optionId === $idKarakter ? 'selected' : '';
            $opsiKarakter .= '<option value="' . $optionId . '" ' . $selected . '>' . $optionNama . '</option>';
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_player}}' => $namaPlayer,
            '{{id}}' => $idNew,
            '{{opsi_karakter}}' => $opsiKarakter,
            '{{id_hidden}}' => $idhiden,
        ]);
    }

    public function addPlayer(string $id, string $nama_player, string $id_karakter): bool
    {
        return $this->model->create($id, $nama_player, $id_karakter);
    }

    public function updatePlayer(string $id, string $nama_player, string $id_karakter): bool
    {
        return $this->model->update($id, $nama_player, $id_karakter);
    }

    public function deletePlayer(string $id): bool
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
