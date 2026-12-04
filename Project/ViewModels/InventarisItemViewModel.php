<?php

class InventarisItemViewModel
{

    public function __construct(private inventarisItemTable $model, private InventarisTable $inventarisModel, private ItemTable $itemModel)
    {
    }
    public function renderList(string $viewPath): string
    {
        $inventaris_item = $this->model->getAll();
        $rowsHtml = '';

        foreach ($inventaris_item as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $id_inventaris = $this->escape((string) $elemen['id_inventaris']);
            $id_item = $this->escape((string) $elemen['id_item']);

            $rowsHtml .= "<tr>
                <td>{$id_inventaris}</td>
                <td>{$id_item}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=inventaris_item&action=edit&id={$id}\">edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=inventaris_item&action=delete&id={$id}\" onclick=\"return confirm('yakin mau hapus inventaris_item ini?');\">hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = "Daftar inventaris_item";

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{inventaris_itemRows}}' => $rowsHtml ?: '<tr><td colspan="3">Data Kosong</td></tr>',
        ]);
    }

    public function renderForm(string $viewPath, ?string $id = null): string
    {
        $inventaris_item = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $inventaris_item !== null;
        $inventaris = $this->inventarisModel->getAll();
        $item = $this->itemModel->getAll();

        $formTitle = $isEdit ? 'Edit inventaris_item' : 'Tambah inventaris_item';
        $formAction = $isEdit
            ? 'index.php?entity=inventaris_item&action=update&id=' . $inventaris_item['id']
            : 'index.php?entity=inventaris_item&action=save';
        $id_inventaris = $isEdit ? $this->escape((string) $inventaris_item['id_inventaris']) : '';
        $id_item = $isEdit ? $this->escape((string) $inventaris_item['id_item']) : '';
        $opsiItem = '<option value="">Pilih Item</option>';
        $opsiInventaris = '<option value="">Pilih Inventaris</option>';
        foreach ($inventaris as $i) {
            $optionId = $this->escape((string) $i['id']);
            $optionNama = $this->escape((string) $i['nama_inventaris']);
            $selected = $optionId === $id_inventaris ? 'selected' : '';
            $opsiInventaris .= '<option value="' . $optionId . '" ' . $selected . '>' . $optionNama . '</option>';
        }

        foreach ($item as $i) {
            $optionId = $this->escape((string) $i['id']);
            $optionNama = $this->escape((string) $i['nama_item']);
            $selected = $optionId === $id_item ? 'selected' : '';
            $opsiItem .= '<option value="' . $optionId . '" ' . $selected . '>' . $optionNama . '</option>';
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{id_inventaris}}' => $id_inventaris,
            '{{id_item}}' => $id_item,
            '{{opsi_inventaris}}' => $opsiInventaris,
            '{{opsi_item}}' => $opsiItem,
        ]);
    }

    public function addinventaris_item(string $id_inventaris, string $id_item): bool
    {
        return $this->model->create($id_inventaris, $id_item);
    }

    public function updateinventaris_item(string $id, string $id_inventaris, $id_item): bool
    {
        return $this->model->update($id, $id_inventaris, $id_item);
    }

    public function deleteinventaris_item(string $id): bool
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