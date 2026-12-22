<?php
/** @var array $tours Туры, уже обогащённые полем total_price */
/** @var array $countries Страны для фильтра */
/** @var int $countryId Выбранная страна */
/** @var string $sort Выбранная сортировка */
?>
<h2>Каталог туров</h2>

<!-- Фильтр по стране (бизнес-логика) -->
<form class="filter-form" method="get" action="/tour/list">
    <label>Страна:
        <select name="country_id">
            <option value="0">Все страны</option>
            <?php foreach ($countries as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $countryId == $c['id'] ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Сортировка:
        <select name="sort">
            <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>По умолчанию</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option>
            <option value="days_desc" <?= $sort === 'days_desc' ? 'selected' : '' ?>>По дням ↓</option>
        </select>
    </label>
    <button type="submit" class="btn">Применить</button>
    <a class="btn" href="/tour/list">Сбросить</a>
</form>

<?php if (empty($tours)): ?>
    <p class="alert">Туры для выбранной страны не найдены.</p>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Название</th>
                <th>Страна</th>
                <th>Дней</th>
                <th>Чел.</th>
                <th>Питание</th>
                <th class="num">Base / сут.</th>
                <th class="num">Итоговая стоимость</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($tours as $tour): ?>
            <tr>
                <td><a href="/tour/view/<?= $tour['id'] ?>"><?= e($tour['title']) ?></a></td>
                <td><?= e($tour['country_name']) ?></td>
                <td><?= $tour['days_count'] ?></td>
                <td><?= $tour['persons_count'] ?></td>
                <td><?= e($tour['meal_label']) ?></td>
                <td class="num"><?= number_format($tour['base_price'], 0, ',', ' ') ?> ₽</td>
                <td class="num"><strong><?= number_format($tour['total_price'], 0, ',', ' ') ?> ₽</strong></td>
                <td class="actions">
                    <a class="btn" href="/tour/edit/<?= $tour['id'] ?>">Изменить</a>
                    <a class="btn btn-danger" href="/tour/delete/<?= $tour['id'] ?>"
                       onclick="return confirm('Удалить тур?');">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

<!-- Недавно просмотренные (сессии) -->
<?php if (!empty($recent ?? [])): ?>
    <div class="recent">
        <h3>Недавно просмотренные</h3>
        <ul>
            <?php foreach ($recent as $r): ?>
                <li><a href="/tour/view/<?= $r['id'] ?>"><?= e($r['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>