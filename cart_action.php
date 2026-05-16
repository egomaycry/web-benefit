<?php
    include "components/core.php";
    header('Content-Type: application/json');

    // Проверяем что пользователь авторизован
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'error' => 'not_logged_in']);
        exit;
    }

    $userId = $_SESSION['user']['id'];

    // Получаем параметры из адресной строки
    $action = '';
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
    }

    $productId = 0;
    if (isset($_GET['product_id'])) {
        $productId = (int)$_GET['product_id'];
    }

    $qty = 1;
    if (isset($_GET['qty'])) {
        $qty = (int)$_GET['qty'];
        if ($qty < 1) {
            $qty = 1;
        }
    }

    $cartId = 0;
    if (isset($_GET['cart_id'])) {
        $cartId = (int)$_GET['cart_id'];
    }


    // === Добавить товар в корзину ===
    if ($action == 'add' && $productId) {

        // Проверяем есть ли уже такой товар в корзине
        $sql = "SELECT * FROM `cart` WHERE `user_id` = '$userId' AND `product_id` = '$productId'";
        $exists = $link->query($sql);

        if ($exists->num_rows > 0) {
            // Товар уже есть - увеличиваем количество
            $row = $exists->fetch_assoc();
            $newQty = $row['qty'] + $qty;

            $sql = "UPDATE `cart` SET `qty` = '$newQty' WHERE `id` = '{$row['id']}'";
            $link->query($sql);
        } else {
            // Товара нет - добавляем новую запись
            $sql = "INSERT INTO `cart` (`user_id`, `product_id`, `qty`)
                    VALUES ('$userId', '$productId', '$qty')";
            $link->query($sql);
        }
    }


    // === Удалить товар из корзины ===
    if ($action == 'remove' && $cartId) {
        $sql = "DELETE FROM `cart` WHERE `id` = '$cartId' AND `user_id` = '$userId'";
        $link->query($sql);
    }


    // === Обновить количество товара в корзине ===
    if ($action == 'update' && $cartId) {
        $sql = "UPDATE `cart` SET `qty` = '$qty' WHERE `id` = '$cartId' AND `user_id` = '$userId'";
        $link->query($sql);
    }


    // === Добавить или удалить из избранного ===
    if ($action == 'favorite' && $productId) {

        // Проверяем есть ли товар в избранном
        $sql = "SELECT * FROM `favorites` WHERE `user_id` = '$userId' AND `product_id` = '$productId'";
        $exists = $link->query($sql);

        if ($exists->num_rows > 0) {
            // Есть - удаляем
            $sql = "DELETE FROM `favorites` WHERE `user_id` = '$userId' AND `product_id` = '$productId'";
            $link->query($sql);
            $inFav = false;
        } else {
            // Нет - добавляем
            $sql = "INSERT INTO `favorites` (`user_id`, `product_id`) VALUES ('$userId', '$productId')";
            $link->query($sql);
            $inFav = true;
        }

        echo json_encode(['success' => true, 'in_favorite' => $inFav]);
        exit;
    }


    // Получаем общее количество товаров в корзине (для значка в шапке)
    $sql = "SELECT COUNT(*) AS c FROM `cart` WHERE `user_id` = '$userId'";
    $result = $link->query($sql);
    $row = $result->fetch_assoc();
    $count = $row['c'];

    echo json_encode(['success' => true, 'count' => $count]);
