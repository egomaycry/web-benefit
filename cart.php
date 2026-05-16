<?php
    include "components/core.php";

    // Проверяем что пользователь авторизован
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $userId = $_SESSION['user']['id'];

    // Получаем все товары из корзины пользователя
    $sql = "SELECT `cart`.`id` AS cart_id, `cart`.`qty`, `products`.*
            FROM `cart`
            LEFT JOIN `products` ON `cart`.`product_id` = `products`.`id`
            WHERE `cart`.`user_id` = '$userId'";
    $items = $link->query($sql);

    // Считаем общую сумму корзины
    $total = 0;
    while ($item = $items->fetch_assoc()) {
        $total = $total + $item['price'] * $item['qty'];
    }

    // Возвращаем указатель на начало для отображения товаров
    $items->data_seek(0);

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <span class="current">Корзина</span>
    </div>
</div>

<div class="cart-page">
    <div class="container">
        <h1>Корзина <span class="cart-count-h">(<?= $items->num_rows ?>)</span></h1>

        <?php if ($items->num_rows == 0) { ?>
            <?php // Если корзина пуста ?>
            <div class="cart-empty">
                <h2>Корзина пуста</h2>
                <p>Добавьте товары из каталога</p>
                <a class="btn-primary" href="catalog.php">В каталог</a>
            </div>
        <?php } else { ?>

        <div class="cart-layout">
            <div>
                <div class="cart-items">

                    <?php // Шапка таблицы корзины ?>
                    <div class="cart-header">
                        <span>Товар</span>
                        <span>Цена</span>
                        <span>Количество</span>
                        <span>Сумма</span>
                        <span></span>
                    </div>

                    <?php // Список товаров в корзине ?>
                    <?php while ($item = $items->fetch_assoc()) { ?>
                        <div class="cart-item" id="cart-row-<?= $item['cart_id'] ?>">
                            <div class="cart-item-info">
                                <div class="cart-item-img">
                                    <?php if ($item['image']) { ?>
                                        <img src="./img/products/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                    <?php } ?>
                                </div>
                                <div>
                                    <a class="cart-item-name" href="product.php?id=<?= $item['id'] ?>"><?= $item['name'] ?></a>
                                    <div class="cart-item-art">Арт: <?= $item['article'] ?></div>
                                </div>
                            </div>
                            <div><?= $item['price'] ?> ₽/<?= $item['unit'] ?></div>
                            <div>
                                <div class="qty-control">
                                    <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, -1, <?= $item['price'] ?>)">−</button>
                                    <input class="qty-input" id="qty-<?= $item['cart_id'] ?>" value="<?= $item['qty'] ?>" readonly>
                                    <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, 1, <?= $item['price'] ?>)">+</button>
                                </div>
                            </div>
                            <div class="cart-item-total" id="sum-<?= $item['cart_id'] ?>"><?= $item['price'] * $item['qty'] ?> ₽</div>
                            <button class="cart-remove-btn" onclick="removeItem(<?= $item['cart_id'] ?>)">X</button>
                        </div>
                    <?php } ?>
                </div>

                <a href="catalog.php" class="cart-continue">← Продолжить покупки</a>
            </div>

            <?php // Сводка заказа справа ?>
            <div class="cart-summary">
                <h3>Итого</h3>
                <div class="summary-row">
                    <span>Товары (<?= $items->num_rows ?>):</span>
                    <strong id="cart-total"><?= $total ?> ₽</strong>
                </div>
                <div class="summary-row">
                    <span>Доставка:</span>
                    <span>Уточняется</span>
                </div>
                <div class="summary-total">
                    <span>К оплате:</span>
                    <span id="cart-total-big"><?= $total ?> ₽</span>
                </div>
                <a class="checkout-btn" href="checkout.php">Оформить заказ →</a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include "components/footer.php"; ?>
