<?php
    // Подключаем общие компоненты (сессия, подключение к БД)
    include "components/core.php";

    // ===== Параметры из адресной строки =====

    // Получаем выбранную категорию (если ?cat=N в URL)
    $catId = 0;
    if (isset($_GET['cat'])) {
        $catId = (int)$_GET['cat'];
    }

    // Получаем способ сортировки (по умолчанию - "по популярности")
    $sort = 'popular';
    if (isset($_GET['sort'])) {
        $sort = $_GET['sort'];
    }

    // Получаем номер текущей страницы (по умолчанию - 1)
    $page = 1;
    if (isset($_GET['page'])) {
        $page = (int)$_GET['page'];
        if ($page < 1) {
            $page = 1;
        }
    }

    // ===== Настройки пагинации =====

    // Сколько товаров показывать на одной странице
    $perPage = 12;

    // Сколько товаров пропустить, чтобы попасть на нужную страницу
    // Например: на 1-й странице пропускаем 0, на 2-й - 12, на 3-й - 24 и т.д.
    $offset = ($page - 1) * $perPage;

    // ===== Сборка SQL-фильтра по категории =====

    // Если выбрана категория - формируем условие WHERE для SQL запроса
    $where = "";
    if ($catId) {
        $where = "WHERE `products`.`category_id` = '$catId'";
    }

    // ===== Определение порядка сортировки =====

    // По умолчанию - по id (можно считать это "по популярности")
    $orderBy = '`products`.`id` ASC';
    if ($sort == 'price_asc') {
        $orderBy = '`products`.`price` ASC';   // от дешёвых к дорогим
    }
    if ($sort == 'price_desc') {
        $orderBy = '`products`.`price` DESC';  // от дорогих к дешёвым
    }
    if ($sort == 'new') {
        $orderBy = '`products`.`is_new` DESC, `products`.`id` DESC';  // сначала новинки
    }

    // ===== Считаем общее число товаров (для расчёта количества страниц) =====

    $sql = "SELECT COUNT(*) AS c FROM `products` $where";
    $result = $link->query($sql);
    $row = $result->fetch_assoc();
    $totalItems = $row['c'];

    // Количество страниц: округляем вверх (например, 25 товаров / 12 = 3 страницы)
    $totalPages = ceil($totalItems / $perPage);
    if ($totalPages < 1) {
        $totalPages = 1;
    }

    // Если запрошенная страница больше последней - возвращаем на последнюю
    if ($page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    }

    // ===== Получаем товары для текущей страницы =====

    // LIMIT $perPage OFFSET $offset - берём только нужный кусок данных
    $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
            FROM `products`
            LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
            $where
            ORDER BY $orderBy
            LIMIT $perPage OFFSET $offset";
    $products = $link->query($sql);

    // ===== Получаем список категорий для бокового меню =====

    // С количеством товаров в каждой категории (через COUNT и GROUP BY)
    $sql = "SELECT `categories`.*, COUNT(`products`.`id`) AS n
            FROM `categories`
            LEFT JOIN `products` ON `products`.`category_id` = `categories`.`id`
            GROUP BY `categories`.`id`
            ORDER BY `categories`.`id`";
    $cats = $link->query($sql);

    // ===== Общее число товаров на сайте (для пункта "Все товары") =====

    $sql = "SELECT COUNT(*) AS c FROM `products`";
    $result = $link->query($sql);
    $row = $result->fetch_assoc();
    $allCount = $row['c'];

    // ===== Если выбрана категория - получаем её данные для заголовка =====

    $current = null;
    if ($catId) {
        $sql = "SELECT * FROM `categories` WHERE id = '$catId'";
        $result = $link->query($sql);
        $current = $result->fetch_assoc();
    }

    // ===== Базовая ссылка для пагинации (сохраняет фильтр и сортировку) =====

    // Например: "catalog.php?cat=3&sort=price_asc&page=" - к этой строке потом дописываем номер страницы
    $baseLink = 'catalog.php?';
    if ($catId) {
        $baseLink .= 'cat=' . $catId . '&';
    }
    $baseLink .= 'sort=' . $sort . '&page=';

    include "components/header.php";
?>

<?php // ===== Хлебные крошки ===== ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <?php if ($current) { ?>
            <a href="catalog.php">Каталог</a> <span class="sep">›</span>
            <span class="current"><?= $current['name'] ?></span>
        <?php } else { ?>
            <span class="current">Каталог товаров</span>
        <?php } ?>
    </div>
</div>

<?php // ===== Заголовок страницы (полоса во всю ширину) ===== ?>
<div class="page-title">
    <div class="container">
        <h1>
            <?php if ($current) { ?>
                <?= $current['name'] ?>
            <?php } else { ?>
                Каталог товаров
            <?php } ?>
        </h1>
        <p>Найдено товаров: <?= $totalItems ?></p>
    </div>
</div>

<div class="container">

    <div class="products-page-layout">

        <?php // ===== Боковое меню с категориями ===== ?>
        <aside>
            <div class="sidebar-card">
                <h3>Категории</h3>
                <a class="sidebar-cat-item <?= !$catId ? 'active' : '' ?>" href="catalog.php">
                    Все товары <span class="sidebar-cat-count"><?= $allCount ?></span>
                </a>
                <?php while ($c = $cats->fetch_assoc()) { ?>
                    <a class="sidebar-cat-item <?= $catId == $c['id'] ? 'active' : '' ?>" href="catalog.php?cat=<?= $c['id'] ?>">
                        <?= $c['name'] ?> <span class="sidebar-cat-count"><?= $c['n'] ?></span>
                    </a>
                <?php } ?>
            </div>
        </aside>

        <?php // ===== Список товаров с панелью сортировки ===== ?>
        <div>
            <div class="products-toolbar">
                <form method="get">
                    <?php // При смене сортировки сохраняем категорию ?>
                    <?php if ($catId) { ?>
                        <input type="hidden" name="cat" value="<?= $catId ?>">
                    <?php } ?>
                    <select class="sort-select" name="sort" onchange="this.form.submit()">
                        <option value="popular"    <?= $sort=='popular'    ? 'selected' : '' ?>>По популярности</option>
                        <option value="price_asc"  <?= $sort=='price_asc'  ? 'selected' : '' ?>>Цена: по возрастанию</option>
                        <option value="price_desc" <?= $sort=='price_desc' ? 'selected' : '' ?>>Цена: по убыванию</option>
                        <option value="new"        <?= $sort=='new'        ? 'selected' : '' ?>>Новинки</option>
                    </select>
                </form>
                <span class="found-count">
                    <?php // Показываем диапазон товаров на текущей странице ?>
                    <?php
                        $fromItem = $offset + 1;
                        $toItem = $offset + $products->num_rows;
                    ?>
                    Показано <?= $fromItem ?>–<?= $toItem ?> из <?= $totalItems ?>
                </span>
            </div>

            <?php // ===== Сетка карточек товаров ===== ?>
            <div class="products-grid-main">
                <?php if ($products->num_rows == 0) { ?>
                    <p class="empty-state">Товары не найдены</p>
                <?php } ?>

                <?php // Цикл по товарам текущей страницы ?>
                <?php while ($p = $products->fetch_assoc()) { ?>
                    <a class="product-card" href="product.php?id=<?= $p['id'] ?>">
                        <div class="product-img">
                            <?php if ($p['image']) { ?>
                                <img src="./img/products/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                            <?php } ?>
                        </div>
                        <div class="product-body">
                            <div class="product-cat"><?= $p['cat_name'] ?></div>
                            <div class="product-name">
                                <?= $p['name'] ?>
                                <?php // Бейджи "Новый" и "Акция" - если соответствующие флаги в БД ?>
                                <?php if ($p['is_new']) { ?>
                                    <span class="badge-new">Новый</span>
                                <?php } ?>
                                <?php if ($p['is_sale']) { ?>
                                    <span class="badge-sale">Акция</span>
                                <?php } ?>
                            </div>
                            <div class="product-art">Арт: <?= $p['article'] ?></div>
                            <div class="product-footer">
                                <div class="product-price"><?= $p['price'] ?> <span class="rub">₽/<?= $p['unit'] ?></span></div>
                                <button class="add-cart-btn" onclick="addToCart(event, <?= $p['id'] ?>)">+</button>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>

            <?php // ===== Пагинация (страницы 1, 2, 3 ...) ===== ?>
            <?php if ($totalPages > 1) { ?>
                <div class="pagination">

                    <?php // Кнопка "Назад" - неактивна если мы на первой странице ?>
                    <?php if ($page > 1) { ?>
                        <a class="page-link page-arrow" href="<?= $baseLink . ($page - 1) ?>">‹</a>
                    <?php } else { ?>
                        <span class="page-link page-arrow disabled">‹</span>
                    <?php } ?>

                    <?php
                        // Логика отображения номеров страниц:
                        // - Если страниц мало (<=7) - показываем все
                        // - Если страниц много - показываем первую, последнюю, текущую и соседние, остальные скрываем многоточием
                        $showAll = ($totalPages <= 7);
                    ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                        <?php
                            // Решаем, показывать ли эту страницу
                            $show = $showAll
                                || $i == 1                         // первая
                                || $i == $totalPages               // последняя
                                || abs($i - $page) <= 1;           // соседи текущей (и сама текущая)
                        ?>
                        <?php if ($show) { ?>
                            <?php if ($i == $page) { ?>
                                <span class="page-link active"><?= $i ?></span>
                            <?php } else { ?>
                                <a class="page-link" href="<?= $baseLink . $i ?>"><?= $i ?></a>
                            <?php } ?>
                        <?php } elseif ($i == 2 || $i == $totalPages - 1) { ?>
                            <?php // Между показанными - многоточие (только один раз слева и справа) ?>
                            <span class="page-dots">…</span>
                        <?php } ?>
                    <?php } ?>

                    <?php // Кнопка "Вперёд" - неактивна если мы на последней странице ?>
                    <?php if ($page < $totalPages) { ?>
                        <a class="page-link page-arrow" href="<?= $baseLink . ($page + 1) ?>">›</a>
                    <?php } else { ?>
                        <span class="page-link page-arrow disabled">›</span>
                    <?php } ?>

                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
