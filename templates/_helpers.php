<?php
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function renderTable(array $rows, array $columns, string $emptyMessage = 'No records found.'): void
{
    if (!$rows) {
        echo '<p>' . e($emptyMessage) . '</p>';
        return;
    }
    echo '<div class="table-wrap"><table><thead><tr>';
    foreach ($columns as $label) {
        echo '<th scope="col">' . e($label) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($columns as $field => $label) {
            echo '<td>' . e($row[$field] ?? '') . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
function csrfField(): void
{
    echo '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}
