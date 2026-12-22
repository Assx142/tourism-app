<?php
/** @var array $tour Текущий тур (обогащённый) */
/** @var string $country Название страны */
/** @var array $recent Недавно просмотренные */
?>
<div class="tour-detail card">
    <a class="btn" href="/tour/list">← К списку</a>
    <h2><?= e($tour['title']) ?></h2>
    <table class="detail-table">
        <tr><th>Страна</th><td><?= e($country) ?></td></tr>
        <tr><th>Продолжительность</th><td><?= (int)$tour['days_count'] ?> дней</td></tr>
        <tr><th>Количество человек</th><td><?= (int)$tour['persons_count'] ?></td></tr>
        <tr><th>Тип питания</th><td><?= e($tour['meal_label']) ?></td></tr>
        <tr><th>Базовая цена за сутки</th><td><?= number_format($tour['base_price'], 0, ',', ' ') ?> ₽</td></tr>
        <tr><th>Итоговая стоимость тура</th>
            <td class="price"><?= number_format($tour['total_price'], 0, ',', ' ') ?> ₽</td></tr>
    </table>
    <div class="form-actions">
        <a class="btn" href="/tour/edit/<?= $tour['id'] ?>">Изменить</a>
        <a class="btn btn-danger" href="/tour/delete/<?= $tour['id'] ?>" onclick="return confirm('Удалить?');">Удалить</a>
    </div>
</div>

<?php if (!empty($recent)): ?>
    <div class="recent">
        <h3>Недавно просмотренные</h3>
        <ul>
            <?php foreach ($recent as $r): ?>
                <?php if ($r['id'] == $tour['id']) continue; ?>
                <li><a href="/tour/view/<?= $r['id'] ?>"><?= e($r['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>