<?php

class inventarisViewModel
{

    public function __construct(private inventarisTable $model)
    {
    }
    public function renderList(string $viewPath): string
    {
        $inventaris = $this->model->getAll();
        $rowsHtml = '';

        foreach ($inventaris as $elemen) {
            $id = $this->escape((string) $elemen['id']);
            $id_player = $this->escape((string) $elemen['id_player']);

            $rowsHtml .= "<tr>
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
        $isEdit = $inventaris !== null;

        $formTitle = $isEdit ? 'Edit inventaris' : 'Tambah inventaris';
        $formAction = $isEdit
            ? 'index.php?entity=inventaris&action=update&id=' . $inventaris['id']
            : 'index.php?entity=inventaris&action=save';
        $id_player = $isEdit ? $this->escape((string) $inventaris['id_player']) : '';
        $idNew = $isEdit ? $this->escape((string) $inventaris['id']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{id_player}}' => $id_player,
            '{{id}}' => $idNew,
        ]);
    }

    public function addinventaris(string $id, string $id_player): bool
    {
        return $this->model->create($id, $id_player);
    }

    public function updateinventaris(string $id, string $id_player): bool
    {
        return $this->model->update($id, $id_player);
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