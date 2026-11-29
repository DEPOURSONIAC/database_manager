<?php
/**
 * Display the content of a table or view.
 *
 * @param int $id Database identifier.
 * @param string $table Table name.
 *
 * @return void
 */
function showTable(int $id, string $table): void
{
    $database_report = getDatabaseById($id);
    $database_name = $database_report['name'];

    $columns = [];
    $rows = [];
    $rowCount = 0;

    if ($database_name !== null) {
        $columns = getTableColumns($database_name, $table);
        $rows = getTableData($database_name, $table);
        $rowCount = getTableCount($database_name, $table);
    }

    view('database/table', [
        'id' => $id,
        'database_name' => $database_name,
        'table_name' => $table,
        'columns' => $columns,
        'rows' => $rows,
        'rowCount' => $rowCount,
    ]);
}