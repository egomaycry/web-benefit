<?php
    include "components/core.php";

    // Проверяем что пользователь авторизован
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $userId = $_SESSION['user']['id'];

    // Получаем данные пользователя
    $sql = "SELECT * FROM `users` WHERE id = '$userId'";
    $result = $link->query($sql);
    $user = $result->fetch_assoc();

    // Получаем товары из корзины
    $sql = "SELECT `cart`.`qty`, `products`.*
            FROM `cart`
            LEFT JOIN `products` ON `cart`.`product_id` = `products`.`id`
            WHERE `cart`.`user_id` = '$userId'";
    $items = $link->query($sql);

    // Считаем общую сумму заказа
    $total = 0;
    while ($item = $items->fetch_assoc()) {
        $total = $total + $item['price'] * $item['qty'];
    }

    // Возвращаем указатель на начало для повторного перебора
    $items->data_seek(0);

    // Если корзина пуста - перенаправляем обратно
    if ($items->num_rows == 0) {
        header("Location: cart.php");
        exit;
    }

    // Если форма заказа отправлена - создаём заказ
    if ($_POST) {
        $address = $_POST['address'];
        $comment = $_POST['comment'];

        // Создаём новый заказ в базе данных
        $sql = "INSERT INTO `orders` (`user_id`, `status_id`, `total`, `address`, `comment`)
                VALUES ('$userId', 1, '$total', '$address', '$comment')";
        $link->query($sql);

        // Получаем номер только что созданного заказа
        $orderId = $link->insert_id;

        // Добавляем все товары из корзины в позиции заказа
        while ($item = $items->fetch_assoc()) {
            $productId = $item['id'];
            $qty = $item['qty'];
            $price = $item['price'];

            $sql = "INSERT INTO `order_items` (`order_id`, `product_id`, `qty`, `price`)
                    VALUES ('$orderId', '$productId', '$qty', '$price')";
            $link->query($sql);
        }

        // Очищаем корзину пользователя
        $sql = "DELETE FROM `cart` WHERE `user_id` = '$userId'";
        $link->query($sql);

        // Перенаправляем на страницу успешного оформления
        header("Location: order_success.php?id=$orderId");
        exit;
    }

    // Возвращаем указатель в начало для отображения товаров
    $items->data_seek(0);

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <a href="cart.php">Корзина</a> <span class="sep">›</span>
        <span class="current">Оформление</span>
    </div>
</div>

<?php // Страница оформления заказа ?>
<div class="checkout-page">
    <div class="container">
        <h1>Оформление заказа</h1>

        <div class="checkout-layout">
            <div>
                <form action="" method="post">

                    <?php // Данные покупателя из его профиля (только для чтения) ?>
                    <div class="auth-card">
                        <h2>Данные покупателя</h2>
                        <p>
                            <label>ФИО</label>
                            <input type="text" value="<?= $user['fullname'] ?>" disabled>
                        </p>
                        <p>
                            <label>Телефон</label>
                            <input type="text" value="<?= $user['phone'] ?>" disabled>
                        </p>
                        <p>
                            <label>Email</label>
                            <input type="text" value="<?= $user['email'] ?>" disabled>
                        </p>
                    </div>

                    <?php // Поля для ввода адреса доставки ?>
                    <div class="auth-card">
                        <h2>Доставка</h2>
                        <p>
                            <label>Адрес доставки</label>
                            <input type="text" name="address" required>
                        </p>
                        <p>
                            <label>Комментарий</label>
                            <textarea name="comment" rows="3"></textarea>
                        </p>
                    </div>

                    <?php // Выбор способа оплаты ?>
                    <div class="auth-card">
                        <h2>Оплата</h2>
                        <p>
                            <label><input type="radio" name="payment" value="cash" checked> Наличными при получении</label>
                        </p>
                        <p>
                            <label><input type="radio" name="payment" value="bank"> Безналичный расчёт</label>
                        </p>
                        <p>
                            <label><input type="radio" name="payment" value="card"> Банковская карта</label>
                        </p>
                    </div>

                    <button class="btn-primary" type="submit">
                        Подтвердить заказ на <?= $total ?> ₽
                    </button>
                </form>
            </div>

            <?php // Сводка заказа с перечнем товаров ?>
            <div>
                <div class="cart-summary">
                    <h3>Ваш заказ</h3>
                    <?php while ($item = $items->fetch_assoc()) { ?>
                        <div class="checkout-item-row">
                            <div>
                                <div class="checkout-item-name"><?= $item['name'] ?></div>
                                <div class="checkout-item-meta">
                                    <?= $item['qty'] ?> <?= $item['unit'] ?> × <?= $item['price'] ?> ₽
                                </div>
                            </div>
                            <strong><?= $item['price'] * $item['qty'] ?> ₽</strong>
                        </div>
                    <?php } ?>
                    <div class="summary-total">
                        <span>Итого:</span>
                        <span><?= $total ?> ₽</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
