<?php

class KarakterViewModel
{
    public function __construct(private KarakterTable $model)
    {
    }
    public function renderList(string $viewPath): string
    {
        $karakter = $this->model->getAll();
        $rowsHtml = '';

        foreach ($karakter as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $nama_karakter = $this->escape((string) $elemen['nama_karakter']);
            $kapasitas_inventori = $elemen['kapasitas_inventori'];

            $rowsHtml .= "<tr>
                <td>{$nama_karakter}</td>
                <td>{$kapasitas_inventori}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=karakter&action=edit&id={$id}\">edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=karakter&action=delete&id={$id}\" onclick=\"return confirm('yakin mau hapus player ini?');\">hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = "Daftar karakter";

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{karakterRows}}' => $rowsHtml ?: '<tr><td colspan="3">Data Kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?string $id = null): string
    {
        $karakter = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $karakter !== null;

        $formTitle = $isEdit ? 'Edit karakter' : 'Tambah karakter';
        $formAction = $isEdit
            ? 'index.php?entity=karakter&action=update&id=' . $karakter['id']
            : 'index.php?entity=karakter&action=save';
        $namaKarakter = $isEdit ? $this->escape((string) $karakter['nama_karakter']) : '';
        $kapasitasInventori = $isEdit ? $this->escape((string) $karakter['kapasitas_inventori']) : '';
        $idNew = $isEdit ? $this->escape((string) $karakter['id']) : '';
        $idhiden = $isEdit ? $this->escape((string) "hidden") : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_karakter}}' => $namaKarakter,
            '{{kapasitas_inventori}}' => $kapasitasInventori,
            '{{id}}' => $idNew,
            '{{id_hidden}}' => $idhiden,
        ]);
    }

    public function addkarakter(string $id, string $nama_karakter, int $kapasitas_inventori): bool
    {
        return $this->model->create($id, $nama_karakter, $kapasitas_inventori);
    }

    public function updatekarakter(string $id, string $nama_player, int $kapasitas_inventori): bool
    {
        return $this->model->update($id, $nama_player, $kapasitas_inventori);
    }

    public function deletekarakter(string $id): bool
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
