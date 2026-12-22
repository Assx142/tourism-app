<?php
/** @var ?array $tour Существующий тур или null для создания */
/** @var string $action URL формы */
/** @var array $countries Страны */
/** @var array $mealTypes Типы питания */
/** @var array $errors Ошибки валидации */
/** @var array $old Старые значения формы */
$v = function ($key) use ($tour, $old) {
    if (!empty($old[$key])) return $old[$key];
    return $tour[$key] ?? '';
};
$isEdit = $tour !== null;
?>
<h2><?= $isEdit ? 'Редактирование тура' : 'Новый тур' ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <strong>Исправьте ошибки:</strong>
        <ul><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="card">
    <div class="form-row">
        <label>Название тура *
            <input type="text" name="title" value="<?= e($v('title')) ?>" required>
        </label>
    </div>
    <div class="form-row">
        <label>Страна *
            <select name="country_id" required>
                <option value="">— Выберите страну —</option>
                <?php foreach ($countries as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= (int)$v('country_id') === (int)$c['id'] ? 'selected' : '' ?>>
                        <?= e($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <div class="form-grid">
        <label>Дней
            <input type="number" name="days_count" min="1" value="<?= (int)$v('days_count') ?: 7 ?>">
        </label>
        <label>Человек
            <input type="number" name="persons_count" min="1" value="<?= (int)$v('persons_count') ?: 1 ?>">
        </label>
    </div>
    <div class="form-grid">
        <label>Стоимость за сутки (₽/чел.)
            <input type="number" name="base_price" min="0" step="0.01" value="<?= e($v('base_price')) ?>">
        </label>
        <label>Тип питания
            <select name="meal_type">
                <?php foreach ($mealTypes as $code => $label): ?>
                    <option value="<?= $code ?>" <?= e($v('meal_type')) === $code ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <p class="hint">Полная стоимость рассчитывается автоматически:<br>
        (базовая цена + надбавка за питание) × дни × человек.</p>
    <div class="form-actions">
        <button type="submit" class="btn btn-success"><?= $isEdit ? 'Сохранить' : 'Создать тур' ?></button>
        <a class="btn" href="/tour/list">Отмена</a>
    </div>
</form>