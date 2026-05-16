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

    // Получаем фильтр по статусу из адресной строки
    $status = 0;
    if (isset($_GET['status'])) {
        $status = (int)$_GET['status'];
    }

    // Если выбран фильтр - добавляем его в запрос
    $where = "";
    if ($status) {
        $where = "AND `orders`.`status_id` = '$status'";
    }

    // Получаем заказы пользователя
    $sql = "SELECT `orders`.*, `order_statuses`.`name` AS status_name
            FROM `orders`
            LEFT JOIN `order_statuses` ON `orders`.`status_id` = `order_statuses`.`id`
            WHERE `orders`.`user_id` = '$userId' $where
            ORDER BY `orders`.`created_at` DESC";
    $orders = $link->query($sql);

    // CSS-классы для разных статусов заказа
    $statusCls = [
        1 => 'status-new',
        2 => 'status-processing',
        3 => 'status-delivered',
        4 => 'status-cancelled'
    ];

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <span class="current">Личный кабинет</span>
    </div>
</div>

<div class="cabinet-page">
    <div class="container">
        <div class="cabinet-layout">

            <?php
                $active = 'orders';
                include "components/cab_sidebar.php";
            ?>

            <?php // Содержимое - список заказов ?>
            <div class="cabinet-content">
                <div class="cab-head">
                    <h2>Мои заказы</h2>
                    <span>Всего: <?= $orders->num_rows ?></span>
                </div>
                <div class="cab-body">

                    <?php // Кнопки-фильтры по статусам ?>
                    <div class="order-filter-row">
                        <a class="order-filter-btn <?= !$status     ? 'active' : '' ?>" href="cabinet.php">Все</a>
                        <a class="order-filter-btn <?= $status == 2 ? 'active' : '' ?>" href="cabinet.php?status=2">В обработке</a>
                        <a class="order-filter-btn <?= $status == 3 ? 'active' : '' ?>" href="cabinet.php?status=3">Доставленные</a>
                        <a class="order-filter-btn <?= $status == 4 ? 'active' : '' ?>" href="cabinet.php?status=4">Отменённые</a>
                    </div>

                    <?php if ($orders->num_rows == 0) { ?>
                        <p class="empty-state">Заказов пока нет</p>
                    <?php } else { ?>
                        <table class="orders-table">
                            <tr>
                                <th>№ заказа</th>
                                <th>Дата</th>
                                <th>Адрес</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                            </tr>
                            <?php while ($o = $orders->fetch_assoc()) { ?>
                                <tr>
                                    <td>#<?= $o['id'] ?></td>
                                    <td><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
                                    <td><?= $o['address'] ?? '—' ?></td>
                                    <td><strong><?= $o['total'] ?> ₽</strong></td>
                                    <td>
                                        <span class="status-badge <?= $statusCls[$o['status_id']] ?>">
                                            <?= $o['status_name'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
