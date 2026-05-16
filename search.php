<?php
    // ============================================================
    // search.php - страница поиска товаров
    // Ищет по названию, артикулу и описанию через LIKE %запрос%
    // ============================================================

    include "components/core.php";

    // Получаем поисковый запрос из адресной строки (?q=...)
    // trim() убирает пробелы по краям, чтобы поиск "  саморез  " работал как "саморез"
    $q = '';
    if (isset($_GET['q'])) {
        $q = trim($_GET['q']);
    }

    // Если запрос непустой - ищем товары в БД
    $results = null;
    if ($q != '') {
        // LIKE '%$q%' - найти все товары, у которых текст содержит $q в любом месте
        // OR между полями - ищем сразу в названии, артикуле и описании
        $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
                FROM `products`
                LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
                WHERE `products`.`name` LIKE '%$q%'
                    OR `products`.`article` LIKE '%$q%'
                    OR `products`.`description` LIKE '%$q%'
                ORDER BY `products`.`name`";
        $results = $link->query($sql);
    }

    include "components/header.php";
?>

<?php // ===== Хлебные крошки ===== ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <span class="current">Поиск</span>
    </div>
</div>

<?php // ===== Страница результатов поиска ===== ?>
<div class="search-page">
    <div class="container">
        <h1>Поиск товаров</h1>

        <?php // Большая форма поиска (на этой странице) - подставляем текущий $q в value ?>
        <form method="get" action="search.php" class="search-bar-big">
            <input type="text" name="q" value="<?= $q ?>" placeholder="Введите название или артикул">
            <button type="submit">Найти</button>
        </form>

        <?php // Три варианта отображения: пустой запрос / ничего не найдено / результаты ?>
        <?php if ($q == '') { ?>
            <p class="empty-state">Введите запрос для поиска товаров</p>
        <?php } elseif ($results->num_rows == 0) { ?>
            <p class="empty-state">По запросу «<?= $q ?>» ничего не найдено</p>
        <?php } else { ?>
            <p class="search-info">По запросу «<?= $q ?>» найдено: <strong><?= $results->num_rows ?></strong> товаров</p>

            <?php // Сетка карточек товаров (тот же формат что и в каталоге) ?>
            <div class="product-grid">
                <?php while ($p = $results->fetch_assoc()) { ?>
                    <a class="product-card" href="product.php?id=<?= $p['id'] ?>">
                        <div class="product-img">
                            <?php if ($p['image']) { ?>
                                <img src="./img/products/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                            <?php } ?>
                        </div>
                        <div class="product-body">
                            <div class="product-cat"><?= $p['cat_name'] ?></div>
                            <div class="product-name"><?= $p['name'] ?></div>
                            <div class="product-art">Арт: <?= $p['article'] ?></div>
                            <div class="product-footer">
                                <div class="product-price"><?= $p['price'] ?> ₽</div>
                                <button class="add-cart-btn" onclick="addToCart(event, <?= $p['id'] ?>)">+</button>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "components/footer.php"; ?>
