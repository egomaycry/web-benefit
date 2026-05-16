<?php
    include "components/core.php";

    // Проверяем что пользователь авторизован
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $orderId = (int)$_GET['id'];
    $userId = $_SESSION['user']['id'];

    // Получаем данные заказа с информацией о статусе
    $sql = "SELECT `orders`.*, `order_statuses`.`name` AS status_name
            FROM `orders`
            LEFT JOIN `order_statuses` ON `orders`.`status_id` = `order_statuses`.`id`
            WHERE `orders`.`id` = '$orderId' AND `orders`.`user_id` = '$userId'";
    $result = $link->query($sql);
    $order = $result->fetch_assoc();

    // Если заказ не найден или принадлежит другому пользователю
    if (!$order) {
        header("Location: index.php");
        exit;
    }

    include "components/header.php";
?>

<?php // Страница успешного оформления заказа ?>
<div class="success-page">
    <div class="container">
        <h1>Заказ оформлен!</h1>
        <p>Спасибо за заказ. Наш менеджер свяжется с вами в ближайшее время.</p>

        <?php // Информация о заказе ?>
        <div class="success-order-card">
            <div class="success-order-row">
                <span>Номер заказа</span>
                <strong>#<?= $orderId ?></strong>
            </div>
            <div class="success-order-row">
                <span>Статус</span>
                <span class="status-badge status-new"><?= $order['status_name'] ?></span>
            </div>
            <div class="success-order-row">
                <span>Сумма</span>
                <strong><?= $order['total'] ?> ₽</strong>
            </div>
            <div class="success-order-row">
                <span>Адрес</span>
                <span><?= $order['address'] ?></span>
            </div>
            <div class="success-order-row">
                <span>Дата</span>
                <span><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span>
            </div>
        </div>

        <div class="success-buttons">
            <a class="btn-primary" href="cabinet.php">Мои заказы</a>
            <a class="btn-outline-dark" href="catalog.php">Продолжить покупки</a>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
