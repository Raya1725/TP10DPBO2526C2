<?php

class ItemViewModel
{

    public function __construct(private ItemTable $model)
    {
    }
    public function renderList(string $viewPath): string
    {
        $item = $this->model->getAll();
        $rowsHtml = '';

        foreach ($item as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $nama_item = $this->escape((string) $elemen['nama_item']);
            $deskripsi = $this->escape((string) $elemen['deskripsi']);

            $rowsHtml .= "<tr>
                <td>{$nama_item}</td>
                <td>{$deskripsi}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=item&action=edit&id={$id}\">edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=item&action=delete&id={$id}\" onclick=\"return confirm('yakin mau hapus item ini?');\">hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = "Daftar item";

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{itemRows}}' => $rowsHtml ?: '<tr><td colspan="3">Data Kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?string $id = null): string
    {
        $item = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $item !== null;

        $formTitle = $isEdit ? 'Edit item' : 'Tambah item';
        $formAction = $isEdit
            ? 'index.php?entity=item&action=update&id=' . $item['id']
            : 'index.php?entity=item&action=save';
        $namaItem = $isEdit ? $this->escape((string) $item['nama_item']) : '';
        $deskripsi = $isEdit ? $this->escape((string) $item['deskripsi']) : '';
        $idNew = $isEdit ? $this->escape((string) $item['id']) : '';
        $idhiden = $isEdit ? $this->escape((string) "hidden") : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_item}}' => $namaItem,
            '{{deskripsi}}' => $deskripsi,
            '{{id}}' => $idNew,
            '{{id_hidden}}' => $idhiden,
        ]);
    }

    public function additem(string $id, string $nama_item, string $deskripsi): bool
    {
        return $this->model->create($id, $nama_item, $deskripsi);
    }

    public function updateitem(string $id, string $nama_item, string $deskripsi): bool
    {
        return $this->model->update($id, $nama_item, $deskripsi);
    }

    public function deleteitem(string $id): bool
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