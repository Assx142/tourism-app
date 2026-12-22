<?php
/**
 * Данные представления переданы контроллером.
 * Далее используем переменные, извлечённые View::render().
 */
?>
<div class="hero">
    <h2>Добро пожаловать в турагентство «Мир Путёвок»</h2>
    <p>Подбор туров по странам мира, расчёт стоимости с учётом типа питания и бронирование путешествий.</p>
    <a class="btn btn-success" href="/tour/list">Каталог туров</a>
    <a class="btn" href="/tour/create">Добавить тур</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Туры</h3>
        <p>Каталог туров с фильтром по стране и автоматическим расчётом стоимости в зависимости от типа питания.</p>
        <a class="btn" href="/tour/list">Открыть</a>
    </div>
    <div class="card">
        <h3>REST API</h3>
        <p>Эндпоинт <code>/api/tours</code> возвращает данные в формате JSON с проверкой токена.</p>
        <code>Authorization: Bearer tourg_14_secret_key_2026</code>
    </div>
</div>