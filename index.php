<?php
// index.php — обновлённая версия

require_once 'config.php';
require_once 'models/BaseModel.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$allowedTables = ['districts', 'doctors', 'diseases', 'patients', 'sick_leaves'];

$table = $_GET['table'] ?? 'sick_leaves';
if (!in_array($table, $allowedTables, true)) {
    $table = 'sick_leaves';
}

$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$model = new BaseModel($table);
$errorMessage = '';

/**
 * Обработка загрузки файла (вынесено для чистоты)
 */
function handleUpload() {
    if (empty($_FILES['scan_file']['name'])) {
        return null;
    }
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['scan_file']['name']));
    if (move_uploaded_file($_FILES['scan_file']['tmp_name'], $uploadDir . $safeName)) {
        return $safeName;
    }
    return null;
}

// Обработка POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    unset($data['submit']);

    if ($table === 'sick_leaves') {
        $uploaded = handleUpload();
        if ($uploaded) {
            $data['scan_file'] = $uploaded;
        }
    }

    
        // Валидация
    foreach ($data as $key => $value) {
        // Даты могут быть пустыми (тогда запишется NULL)
        $isDate = in_array($key, ['hire_date', 'birth_date', 'issued_at']);
        
        if (trim((string)$value) === '' && $key !== 'scan_file' && !$isDate) {
            $errorMessage = "Поле «{$key}» не должно быть пустым.";
            break;
        }
        
        // Если дата пустая, передаем в базу NULL, а не пустую строку
        if (trim((string)$value) === '' && $isDate) {
            $data[$key] = null;
        }
    }

    if (empty($errorMessage)) {
        if ($model->save($data, $id)) {
            header("Location: index.php?table=$table");
            exit;
        }
        $errorMessage = 'Не удалось сохранить данные.';
    }
}

// Удаление
if ($action === 'delete' && $id) {
    $result = $model->delete($id);
    if ($result !== true) {
        $errorMessage = $result;
    } else {
        header("Location: index.php?table=$table");
        exit;
    }
}

// Выборка данных
$item = null;
if ($action === 'index') {
    $items = $model->getAll();
} elseif (($action === 'show' || $action === 'edit') && $id) {
    $item = $model->getById($id);
}

require_once 'views/layout.php';