<?php
// Функция для перевода названий колонок на русский
function rusField($key) {
    $map = [
        'id' => 'ID',
        'name' => 'Название',
        'full_name' => 'ФИО',
        'specialty' => 'Специальность',
        'description' => 'Описание',
        'district_id' => 'Район (ID)',
        'patient_id' => 'Пациент (ID)',
        'doctor_id' => 'Врач (ID)',
        'disease_id' => 'Болезнь (ID)',
        'diagnosis_text' => 'Текст диагноза',
        'days_count' => 'Дней',
        'scan_file' => 'Файл скана',
        'population' => 'Население',
        'hire_date' => 'Дата приёма',
        'severity' => 'Степень тяжести',
        'birth_date' => 'Дата рождения',
        'issued_at' => 'Дата выдачи',
    ];
    return $map[$key] ?? $key;
}

// Функция для перевода названий таблиц
function rusTable($table) {
    $map = [
        'sick_leaves' => 'Больничные листы',
        'patients' => 'Пациенты',
        'doctors' => 'Врачи',
        'diseases' => 'Болезни',
        'districts' => 'Районы',
    ];
    return $map[$table] ?? $table;
}

// Функция защиты от XSS (экранирование HTML)
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(rusTable($table)) ?> — Медкарта</title>
    <!-- Подключаем Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Подключаем твои кастомные стили -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">🏥 Медкарта</span>
        <div class="navbar-nav flex-row gap-2">
            <a class="nav-link <?= $table === 'sick_leaves' ? 'active fw-bold' : '' ?>" href="index.php?table=sick_leaves">Больничные листы</a>
            <a class="nav-link <?= $table === 'patients' ? 'active fw-bold' : '' ?>" href="index.php?table=patients">Пациенты</a>
            <a class="nav-link <?= $table === 'doctors' ? 'active fw-bold' : '' ?>" href="index.php?table=doctors">Врачи</a>
            <a class="nav-link <?= $table === 'diseases' ? 'active fw-bold' : '' ?>" href="index.php?table=diseases">Болезни</a>
            <a class="nav-link <?= $table === 'districts' ? 'active fw-bold' : '' ?>" href="index.php?table=districts">Районы</a>
        </div>
    </div>
</nav>

<main class="container my-4">

    <!-- Блок вывода ошибок -->
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?= e($errorMessage) ?></div>
    <?php endif; ?>

    <?php if ($action === 'index'): ?>
        <!-- ЭКРАН 1: СПИСОК ЗАПИСЕЙ -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="page-title mb-0"><?= e(rusTable($table)) ?></h2>
            <a href="index.php?table=<?= e($table) ?>&action=create" class="btn btn-success">+ Добавить</a>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <?php if (!empty($items)): ?>
                                <?php foreach (array_keys($items[0]) as $col): ?>
                                    <th><?= e(rusField($col)) ?></th>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <th class="text-end">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $row): ?>
                            <tr>
                                <?php foreach ($row as $key => $val): ?>
                                    <td>
                                        <?php if ($key === 'scan_file' && !empty($val)): ?>
                                            <!-- Если это файл, выводим ссылку для просмотра -->
                                            <a href="uploads/<?= e($val) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Открыть файл</a>
                                        <?php else: ?>
                                            <!-- Иначе выводим текст -->
                                            <?= e($val) ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-end">
                                    <a href="index.php?table=<?= e($table) ?>&action=show&id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-info">Просмотр</a>
                                    <a href="index.php?table=<?= e($table) ?>&action=edit&id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-warning">Ред.</a>
                                    <a href="index.php?table=<?= e($table) ?>&action=delete&id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete(this)">Удалить</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($action === 'show'): ?>
        <!-- ЭКРАН 2: ПРОСМОТР ОДНОЙ ЗАПИСИ -->
        <h2 class="page-title mb-3">Просмотр записи #<?= (int)$id ?></h2>
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <?php foreach ($item as $key => $val): ?>
                        <dt class="col-sm-4 text-muted"><?= e(rusField($key)) ?></dt>
                        <dd class="col-sm-8">
                            <?php if ($key === 'scan_file' && !empty($val)): ?>
                                <a href="uploads/<?= e($val) ?>" target="_blank">Скачать / Открыть файл</a>
                            <?php else: ?>
                                <?= e($val) ?>
                            <?php endif; ?>
                        </dd>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>
        <a href="index.php?table=<?= e($table) ?>" class="btn btn-secondary mt-3">← Назад к списку</a>

    <?php elseif ($action === 'create' || $action === 'edit'): ?>
        <!-- ЭКРАН 3: СОЗДАНИЕ ИЛИ РЕДАКТИРОВАНИЕ -->
        <h2 class="page-title mb-3"><?= $action === 'create' ? 'Добавление' : 'Редактирование #' . (int)$id ?></h2>
        <div class="card">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data"
                      action="index.php?table=<?= e($table) ?><?= $action === 'edit' ? '&id=' . (int)$id : '' ?>">

                    <?php
                    // 1. Определяем СПИСОК ПОЛЕЙ для каждой таблицы (без значений)
                    $formFields = [];
                    if ($table === 'sick_leaves') $formFields = ['issued_at', 'patient_id', 'doctor_id', 'disease_id', 'diagnosis_text', 'days_count'];
                    if ($table === 'patients')    $formFields = ['full_name', 'birth_date', 'district_id'];
                    if ($table === 'doctors')     $formFields = ['full_name', 'specialty', 'hire_date'];
                    if ($table === 'diseases')    $formFields = ['name', 'description', 'severity'];
                    if ($table === 'districts')   $formFields = ['name', 'population'];

                    // 2. Выводим поля и подставляем значения, если они есть
                    foreach ($formFields as $key):
                        // Если это редактирование и данные есть - берем из базы, иначе пусто
                        $value = ($action === 'edit' && isset($item[$key])) ? $item[$key] : '';
                        
                        // Проверяем на дату (для календарика)
                        $isDate = in_array($key, ['hire_date', 'birth_date', 'issued_at']);
                    ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><?= e(rusField($key)) ?></label>
                            <input type="<?= $isDate ? 'date' : 'text' ?>" 
                                   name="<?= e($key) ?>" 
                                   value="<?= e($value) ?>" 
                                   class="form-control" 
                                   <?= $isDate ? '' : 'required' ?>>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($table === 'sick_leaves'): ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Скан больничного (файл)</label>
                            <input type="file" name="scan_file" class="form-control">
                            <?php if ($action === 'edit' && !empty($item['scan_file'])): ?>
                                <small class="text-muted">Текущий файл: <?= e($item['scan_file']) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-primary">Сохранить</button>
                        <a href="index.php?table=<?= e($table) ?>" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

</main>

<!-- Скрипт для подтверждения удаления -->
<script>
    function confirmDelete(link) {
        var row = link.closest('tr');
        var id = row.querySelector('td').innerText;
        return confirm('Удалить запись с ID = ' + id + '?');
    }
</script>

</body>
</html>