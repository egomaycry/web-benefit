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

    // Удаление товара из избранного
    if (isset($_GET['remove'])) {
        $productId = (int)$_GET['remove'];

        $sql = "DELETE FROM `favorites` WHERE user_id = '$userId' AND product_id = '$productId'";
        $link->query($sql);

        header("Location: favorites.php");
        exit;
    }

    // Получаем все избранные товары пользователя
    $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
            FROM `favorites`
            LEFT JOIN `products` ON `favorites`.`product_id` = `products`.`id`
            LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
            WHERE `favorites`.`user_id` = '$userId'
            ORDER BY `favorites`.`id` DESC";
    $favs = $link->query($sql);

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <a href="cabinet.php">Кабинет</a> <span class="sep">›</span>
        <span class="current">Избранное</span>
    </div>
</div>

<div class="cabinet-page">
    <div class="container">
        <div class="cabinet-layout">

            <?php
                $active = 'favs';
                include "components/cab_sidebar.php";
            ?>

            <?php // Список избранных товаров ?>
            <div class="cabinet-content">
                <div class="cab-head">
                    <h2>Избранное</h2>
                    <span>Товаров: <?= $favs->num_rows ?></span>
                </div>
                <div class="cab-body">

                    <?php if ($favs->num_rows == 0) { ?>
                        <p class="empty-state">В избранном пока ничего нет</p>
                    <?php } else { ?>
                        <div class="product-grid">
                            <?php while ($p = $favs->fetch_assoc()) { ?>
                                <div class="product-card fav-card">
                                    <a href="product.php?id=<?= $p['id'] ?>">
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
                                    <a class="fav-remove" href="favorites.php?remove=<?= $p['id'] ?>">X</a>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
