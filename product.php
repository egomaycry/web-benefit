<?php
    include "components/core.php";

    $id = (int)$_GET['id'];

    // Получаем данные товара
    $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
            FROM `products`
            LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
            WHERE `products`.`id` = '$id'";
    $result = $link->query($sql);
    $p = $result->fetch_assoc();

    // Если товар не найден - возвращаемся в каталог
    if (!$p) {
        header("Location: catalog.php");
        exit;
    }

    // Получаем 4 похожих товара из той же категории
    $catId = $p['category_id'];
    $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
            FROM `products`
            LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
            WHERE `products`.`category_id` = '$catId' AND `products`.`id` != '$id'
            LIMIT 4";
    $similar = $link->query($sql);

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <a href="catalog.php">Каталог</a> <span class="sep">›</span>
        <a href="catalog.php?cat=<?= $p['category_id'] ?>"><?= $p['cat_name'] ?></a> <span class="sep">›</span>
        <span class="current"><?= $p['name'] ?></span>
    </div>
</div>

<div class="container">
    <div class="product-detail">

        <div class="product-detail-grid">

            <?php // Изображение товара слева ?>
            <div>
                <div class="product-main-img">
                    <?php if ($p['image']) { ?>
                        <img src="./img/products/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                    <?php } ?>
                </div>
            </div>

            <?php // Информация о товаре справа ?>
            <div class="product-info">
                <div class="product-tags">
                    <?php if ($p['is_new']) { ?>
                        <span class="badge-new">Новый</span>
                    <?php } ?>
                    <?php if ($p['is_sale']) { ?>
                        <span class="badge-sale">Акция</span>
                    <?php } ?>
                    <span class="tag">
                        <?php if ($p['stock'] > 0) { ?>
                            В наличии
                        <?php } else { ?>
                            Под заказ
                        <?php } ?>
                    </span>
                    <?php if ($p['manufacturer']) { ?>
                        <span class="tag"><?= $p['manufacturer'] ?></span>
                    <?php } ?>
                </div>

                <h1><?= $p['name'] ?></h1>
                <p class="art">Арт: <?= $p['article'] ?></p>

                <div class="price-block">
                    <div class="price-main"><?= $p['price'] ?> ₽</div>
                    <div class="price-unit">/ <?= $p['unit'] ?></div>
                </div>

                <?php // Оптовые цены со скидками ?>
                <div class="price-tiers">
                    <p>При заказе от 100 <?= $p['unit'] ?> — <strong><?= round($p['price'] * 0.87) ?> ₽</strong></p>
                    <p>При заказе от 500 <?= $p['unit'] ?> — <strong><?= round($p['price'] * 0.78) ?> ₽</strong></p>
                </div>

                <?php // Выбор количества и кнопка добавления в корзину ?>
                <div class="quantity-block">
                    <div class="qty-control">
                        <button class="qty-btn" onclick="changeQty(-1)">−</button>
                        <input class="qty-input" type="number" value="1" min="1" id="detailQty">
                        <button class="qty-btn" onclick="changeQty(1)">+</button>
                    </div>
                    <button class="btn-add-to-cart" onclick="addToCartDetail(<?= $p['id'] ?>)">Добавить в корзину</button>
                </div>

                <p>
                    <button class="action-btn" onclick="toggleFavorite(<?= $p['id'] ?>, this)">В избранное</button>
                </p>

                <?php // Таблица характеристик товара ?>
                <div class="product-chars">
                    <h3>Характеристики</h3>
                    <table class="chars-table">
                        <tr><td>Категория</td><td><?= $p['cat_name'] ?></td></tr>
                        <tr><td>Артикул</td><td><?= $p['article'] ?></td></tr>
                        <?php if ($p['manufacturer']) { ?>
                            <tr><td>Производитель</td><td><?= $p['manufacturer'] ?></td></tr>
                        <?php } ?>
                        <tr><td>Единица</td><td><?= $p['unit'] ?></td></tr>
                        <tr>
                            <td>Остаток</td>
                            <td>
                                <?php if ($p['stock'] > 0) { ?>
                                    <?= $p['stock'] ?> <?= $p['unit'] ?>
                                <?php } else { ?>
                                    Под заказ
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <?php // Вкладки с описанием и доставкой ?>
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab(this,'desc')">Описание</button>
            <button class="tab-btn" onclick="switchTab(this,'delivery')">Доставка и оплата</button>
        </div>

        <div class="tab-content active" id="tab-desc">
            <p>
                <?php if ($p['description']) { ?>
                    <?= $p['description'] ?>
                <?php } else { ?>
                    Описание товара отсутствует.
                <?php } ?>
            </p>
        </div>

        <div class="tab-content" id="tab-delivery">
            <div class="delivery-grid">
                <div>
                    <h4>Доставка</h4>
                    <ul>
                        <li>Доставка по Омску — в день заказа</li>
                        <li>По области — 1–2 дня</li>
                        <li>Регионы России — от 3 дней</li>
                        <li>Самовывоз со склада бесплатно</li>
                    </ul>
                </div>
                <div>
                    <h4>Оплата</h4>
                    <ul>
                        <li>Наличными при получении</li>
                        <li>Безналичный расчёт с НДС</li>
                        <li>Банковская карта</li>
                        <li>Отсрочка платежа для дилеров</li>
                    </ul>
                </div>
            </div>
        </div>

        <?php // Похожие товары внизу ?>
        <?php if ($similar->num_rows > 0) { ?>
            <div class="similar-section">
                <div class="products-header">
                    <h2>Похожие товары</h2>
                    <a class="view-all" href="catalog.php?cat=<?= $p['category_id'] ?>">Все товары →</a>
                </div>
                <div class="product-grid">
                    <?php while ($s = $similar->fetch_assoc()) { ?>
                        <a class="product-card" href="product.php?id=<?= $s['id'] ?>">
                            <div class="product-img">
                                <?php if ($s['image']) { ?>
                                    <img src="./img/products/<?= $s['image'] ?>" alt="<?= $s['name'] ?>">
                                <?php } ?>
                            </div>
                            <div class="product-body">
                                <div class="product-cat"><?= $s['cat_name'] ?></div>
                                <div class="product-name"><?= $s['name'] ?></div>
                                <div class="product-art">Арт: <?= $s['article'] ?></div>
                                <div class="product-footer">
                                    <div class="product-price"><?= $s['price'] ?> ₽</div>
                                    <button class="add-cart-btn" onclick="addToCart(event, <?= $s['id'] ?>)">+</button>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>

    </div>
</div>

<?php include "components/footer.php"; ?>
