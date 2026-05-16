<?php
    include "components/core.php";

    // Проверяем что пользователь авторизован и является администратором
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
    if ($_SESSION['user']['role'] != 2) {
        header("Location: login.php");
        exit;
    }


    // === Обработка форм администратора ===

    // Смена статуса заказа
    if (isset($_POST['order_id'])) {
        $orderId = $_POST['order_id'];
        $statusId = $_POST['status_id'];

        $sql = "UPDATE `orders` SET `status_id` = '$statusId' WHERE `id` = '$orderId'";
        $link->query($sql);
    }

    // Удаление пользователя (нельзя удалить администратора)
    if (isset($_GET['del_user'])) {
        $userId = $_GET['del_user'];

        $sql = "DELETE FROM `users` WHERE `id` = '$userId' AND `role_id` != 2";
        $link->query($sql);

        header("Location: admin.php?tab=users");
        exit;
    }

    // Добавление нового товара
    if (isset($_POST['add_prod'])) {
        // Забираем все поля формы из POST
        $category = $_POST['cat'];          // id выбранной категории
        $name = $_POST['name'];             // наименование товара
        $article = $_POST['article'];       // артикул (например AX-2024-001)
        $price = $_POST['price'];           // цена в рублях
        $unit = $_POST['unit'];             // единица измерения (шт, м, кг и т.д.)
        $stock = $_POST['stock'];           // остаток на складе
        $description = $_POST['desc'];      // описание товара (большой текст)
        $manufacturer = $_POST['mfr'];      // производитель

        // Чекбоксы: если галочка стоит - в $_POST приходит значение,
        // если не стоит - элемента в $_POST вообще нет. Поэтому проверяем isset.
        $is_new = 0;
        if (isset($_POST['is_new'])) {
            $is_new = 1;
        }

        $is_sale = 0;
        if (isset($_POST['is_sale'])) {
            $is_sale = 1;
        }

        // Загрузка картинки товара через input type="file"
        // $_FILES - суперглобальный массив с инфой о загруженных файлах
        // Если файл не выбран - $_FILES['image']['name'] будет пустой строкой
        $image = '';
        if ($_FILES['image']['name']) {
            // Используем оригинальное имя файла
            $image = $_FILES['image']['name'];
            // Перемещаем загруженный файл из временной папки PHP в img/products/
            move_uploaded_file($_FILES['image']['tmp_name'], 'img/products/' . $image);
        }

        // Записываем новый товар в БД
        $sql = "INSERT INTO `products` (`category_id`, `name`, `article`, `price`, `unit`, `stock`, `description`, `manufacturer`, `is_new`, `is_sale`, `image`)
            VALUES ('$category', '$name', '$article', '$price', '$unit', '$stock', '$description', '$manufacturer', '$is_new', '$is_sale', '$image')";
        $link->query($sql);

        // Редирект на список товаров (предотвращаем повторную отправку формы при F5)
        header("Location: admin.php?tab=products");
        exit;
    }

    // Редактирование существующего товара
    if (isset($_POST['edit_prod'])) {
        $productId = $_POST['pid'];         // id редактируемого товара (из скрытого поля)
        $category = $_POST['cat'];
        $name = $_POST['name'];
        $article = $_POST['article'];
        $price = $_POST['price'];
        $unit = $_POST['unit'];
        $stock = $_POST['stock'];
        $description = $_POST['desc'];
        $manufacturer = $_POST['mfr'];

        $is_new = 0;
        if (isset($_POST['is_new'])) {
            $is_new = 1;
        }

        $is_sale = 0;
        if (isset($_POST['is_sale'])) {
            $is_sale = 1;
        }

        // По умолчанию оставляем текущую картинку (берём её из скрытого поля current_image,
        // которое мы кладём в форму при открытии редактирования).
        // Если же админ выбрал новый файл - заменяем картинку на новую.
        $image = $_POST['current_image'];
        if ($_FILES['image']['name']) {
            $image = $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], 'img/products/' . $image);
        }

        // Обновляем все поля товара в БД одним запросом
        $sql = "UPDATE `products` SET
            `category_id` = '$category',
            `name` = '$name',
            `article` = '$article',
            `price` = '$price',
            `unit` = '$unit',
            `stock` = '$stock',
            `description` = '$description',
            `manufacturer` = '$manufacturer',
            `is_new` = '$is_new',
            `is_sale` = '$is_sale',
            `image` = '$image'
            WHERE `id` = '$productId'";
        $link->query($sql);

        header("Location: admin.php?tab=products");
        exit;
    }

    // Удаление товара
    if (isset($_GET['del_prod'])) {
        $productId = $_GET['del_prod'];

        $sql = "DELETE FROM `products` WHERE `id` = '$productId'";
        $link->query($sql);

        header("Location: admin.php?tab=products");
        exit;
    }

    // Добавление новой категории
    if (isset($_POST['add_cat'])) {
        $catName = $_POST['cat_name'];

        $sql = "INSERT INTO `categories` (`name`) VALUES ('$catName')";
        $link->query($sql);

        header("Location: admin.php?tab=cats");
        exit;
    }

    // Удаление категории
    if (isset($_GET['del_cat'])) {
        $catId = $_GET['del_cat'];

        $sql = "DELETE FROM `categories` WHERE `id` = '$catId'";
        $link->query($sql);

        header("Location: admin.php?tab=cats");
        exit;
    }

    // Удаление сообщения
    if (isset($_GET['del_msg'])) {
        $messageId = $_GET['del_msg'];

        $sql = "DELETE FROM `messages` WHERE `id` = '$messageId'";
        $link->query($sql);

        header("Location: admin.php?tab=messages");
        exit;
    }


    // === Определяем какую вкладку показать ===
    $tab = 'stats';
    if (isset($_GET['tab'])) {
        $tab = $_GET['tab'];
    }

    // Если редактируем товар, открываем форму редактирования
    $edit = null;
    if (isset($_GET['edit'])) {
        $editId = (int)$_GET['edit'];

        $sql = "SELECT * FROM `products` WHERE `id` = '$editId'";
        $result = $link->query($sql);
        $edit = $result->fetch_assoc();

        $tab = 'add';
    }


    // === Получаем данные для отображения ===

    // Категории с количеством товаров в каждой
    $sql = "SELECT `categories`.*, COUNT(`products`.`id`) AS n
            FROM `categories`
            LEFT JOIN `products` ON `products`.`category_id` = `categories`.`id`
            GROUP BY `categories`.`id`
            ORDER BY `categories`.`id`";
    $cats = $link->query($sql);

    // Все возможные статусы заказа
    $statuses = $link->query("SELECT * FROM `order_statuses`");

    // Считаем количество новых заказов (для значка в меню)
    $sql = "SELECT COUNT(*) AS c FROM `orders` WHERE `status_id` = 1";
    $result = $link->query($sql);
    $row = $result->fetch_assoc();
    $newOrders = $row['c'];

    // CSS-классы для разных статусов заказа
    $statusCls = [
        1 => 'status-new',
        2 => 'status-processing',
        3 => 'status-delivered',
        4 => 'status-cancelled'
    ];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styles/style.css">
    <title>Админ-панель — BENEFIT</title>
</head>
<body>

<div class="admin-page">

    <?php // Боковое меню админ-панели ?>
    <div class="admin-sidebar">
        <div class="admin-logo-area">
            <strong>BENEFIT</strong>
            <div class="admin-role">Панель управления</div>
        </div>
        <ul class="adm-nav">
            <li><a href="?tab=stats"    class="<?= $tab=='stats'    ? 'active' : '' ?>">Статистика</a></li>
            <li>
                <a href="?tab=orders" class="<?= $tab=='orders' ? 'active' : '' ?>">
                    Заказы
                    <?php if ($newOrders) { ?>
                        <span class="adm-badge"><?= $newOrders ?></span>
                    <?php } ?>
                </a>
            </li>
            <li><a href="?tab=products" class="<?= $tab=='products' ? 'active' : '' ?>">Товары</a></li>
            <li><a href="?tab=add"      class="<?= $tab=='add'      ? 'active' : '' ?>">Добавить товар</a></li>
            <li><a href="?tab=cats"     class="<?= $tab=='cats'     ? 'active' : '' ?>">Категории</a></li>
            <li><a href="?tab=users"    class="<?= $tab=='users'    ? 'active' : '' ?>">Пользователи</a></li>
            <li><a href="?tab=messages" class="<?= $tab=='messages' ? 'active' : '' ?>">Сообщения</a></li>
        </ul>
    </div>

    <?php // Основная часть админ-панели ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="admin-page-title">
                <?php if ($edit) { ?>
                    Редактирование товара
                <?php } else { ?>
                    Админ-панель
                <?php } ?>
            </h1>
            <div class="adm-user">
                <a href="index.php" class="adm-btn">← На сайт</a>
                <a href="logout.php">Выйти</a>
            </div>
        </div>

        <div class="admin-body">

        <?php if ($tab == 'stats') {

            // Считаем количество всех заказов
            $sql = "SELECT COUNT(*) AS c FROM `orders`";
            $result = $link->query($sql);
            $row = $result->fetch_assoc();
            $oCount = $row['c'];

            // Считаем количество пользователей
            $sql = "SELECT COUNT(*) AS c FROM `users`";
            $result = $link->query($sql);
            $row = $result->fetch_assoc();
            $uCount = $row['c'];

            // Считаем количество товаров
            $sql = "SELECT COUNT(*) AS c FROM `products`";
            $result = $link->query($sql);
            $row = $result->fetch_assoc();
            $pCount = $row['c'];

            // Считаем общую сумму заказов (кроме отменённых)
            $sql = "SELECT SUM(total) AS s FROM `orders` WHERE `status_id` != 4";
            $result = $link->query($sql);
            $row = $result->fetch_assoc();
            $rev = $row['s'];
        ?>
            <?php // Карточки со статистикой ?>
            <div class="adm-stats">
                <div class="adm-stat">
                    <div class="adm-stat-label">Новых заказов</div>
                    <div class="adm-stat-val"><?= $newOrders ?></div>
                    <div>Всего: <?= $oCount ?></div>
                </div>
                <div class="adm-stat">
                    <div class="adm-stat-label">Выручка</div>
                    <div class="adm-stat-val"><?= $rev ?: 0 ?> ₽</div>
                </div>
                <div class="adm-stat">
                    <div class="adm-stat-label">Клиентов</div>
                    <div class="adm-stat-val"><?= $uCount ?></div>
                </div>
                <div class="adm-stat">
                    <div class="adm-stat-label">Товаров</div>
                    <div class="adm-stat-val"><?= $pCount ?></div>
                </div>
            </div>

        <?php } elseif ($tab == 'orders') {

            // Получаем все заказы с информацией о клиенте и статусе
            $sql = "SELECT `orders`.*, `users`.`fullname`, `order_statuses`.`name` AS status_name
                    FROM `orders`
                    LEFT JOIN `users` ON `orders`.`user_id` = `users`.`id`
                    LEFT JOIN `order_statuses` ON `orders`.`status_id` = `order_statuses`.`id`
                    ORDER BY `orders`.`created_at` DESC";
            $orders = $link->query($sql);
        ?>
            <?php // Таблица всех заказов ?>
            <table class="adm-table">
                <tr>
                    <th>№</th>
                    <th>Клиент</th>
                    <th>Сумма</th>
                    <th>Адрес</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th>Изменить</th>
                </tr>
                <?php while ($o = $orders->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= $o['fullname'] ?></td>
                        <td><?= $o['total'] ?> ₽</td>
                        <td><?= $o['address'] ?></td>
                        <td><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
                        <td>
                            <span class="status-badge <?= $statusCls[$o['status_id']] ?>">
                                <?= $o['status_name'] ?>
                            </span>
                        </td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status_id">
                                    <?php $statuses->data_seek(0); ?>
                                    <?php while ($s = $statuses->fetch_assoc()) { ?>
                                        <option value="<?= $s['id'] ?>" <?= $s['id']==$o['status_id'] ? 'selected' : '' ?>>
                                            <?= $s['name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button class="adm-btn" type="submit">OK</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } elseif ($tab == 'products') {

            // Получаем поисковый запрос из адресной строки (?q=...)
            // trim() убирает пробелы по краям
            $q = '';
            if (isset($_GET['q'])) {
                $q = trim($_GET['q']);
            }

            // Если есть запрос - формируем WHERE для фильтрации товаров
            // LIKE '%$q%' - ищем подстроку в названии, артикуле или категории
            $where = '';
            if ($q != '') {
                $where = "WHERE `products`.`name` LIKE '%$q%'
                       OR `products`.`article` LIKE '%$q%'
                       OR `categories`.`name` LIKE '%$q%'";
            }

            // Получаем товары (с фильтром или без) с названиями категорий
            $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
                    FROM `products`
                    LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
                    $where
                    ORDER BY `products`.`id` DESC";
            $prods = $link->query($sql);
        ?>
            <?php // Форма поиска над таблицей товаров ?>
            <div class="adm-products-toolbar">
                <form method="get" class="adm-search">
                    <input type="hidden" name="tab" value="products">

                    <input type="text" name="q" value="<?= $q ?>" placeholder="Поиск по названию, артикулу или категории...">

                    <?php // Кнопка "Сбросить" появляется только если что-то ищем ?>
                    <?php if ($q != '') { ?>
                        <a href="?tab=products" class="adm-search-clear" title="Сбросить поиск">✕</a>
                    <?php } ?>

                    <button type="submit">Найти</button>
                </form>
            </div>

            <?php // Показываем сколько найдено если был запрос ?>
            <?php if ($q != '') { ?>
                <p class="adm-search-info">По запросу «<?= $q ?>» найдено: <strong><?= $prods->num_rows ?></strong></p>
            <?php } ?>

            <?php // Список товаров с кнопками редактирования и удаления ?>
            <table class="adm-table">
                <tr>
                    <th>ID</th>
                    <th>Артикул</th>
                    <th>Наименование</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Остаток</th>
                    <th>Действия</th>
                </tr>

                <?php // Если ничего не нашли - выводим сообщение в одну ячейку на всю ширину ?>
                <?php if ($prods->num_rows == 0) { ?>
                    <tr><td colspan="7" class="adm-empty">Ничего не найдено</td></tr>
                <?php } ?>

                <?php while ($p = $prods->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td><?= $p['article'] ?></td>
                        <td><?= $p['name'] ?></td>
                        <td><?= $p['cat_name'] ?></td>
                        <td><?= $p['price'] ?> ₽</td>
                        <td><?= $p['stock'] ?> <?= $p['unit'] ?></td>
                        <td>
                            <a class="adm-act adm-act-edit" href="?edit=<?= $p['id'] ?>">Ред.</a>
                            <a class="adm-act adm-act-del" href="?del_prod=<?= $p['id'] ?>" onclick="return confirm('Удалить?')">X</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } elseif ($tab == 'add') { ?>
            <?php // Форма добавления / редактирования товара ?>
            <form method="post" class="adm-form" enctype="multipart/form-data">

                <?php if ($edit) { ?>
                    <input type="hidden" name="edit_prod" value="1">
                    <input type="hidden" name="pid" value="<?= $edit['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= $edit['image'] ?>">
                <?php } else { ?>
                    <input type="hidden" name="add_prod" value="1">
                <?php } ?>

                <p>
                    <label>Изображение</label>
                    <span class="image-upload-row">
                        <span class="image-upload-preview <?= ($edit && $edit['image']) ? '' : 'empty' ?>">
                            <?php if ($edit && $edit['image']) { ?>
                                <img src="./img/products/<?= $edit['image'] ?>" alt="">
                            <?php } ?>
                        </span>
                        <input type="file" name="image" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                    </span>
                    <?php if ($edit && $edit['image']) { ?>
                        <small style="display:block; margin-top:6px; color:var(--gray-light); font-size:12px;">
                            Текущий файл: <?= $edit['image'] ?>. Чтобы оставить — не выбирай новый.
                        </small>
                    <?php } ?>
                </p>

                <p>
                    <label>Наименование</label>
                    <input type="text" name="name" value="<?= $edit['name'] ?? '' ?>" required>
                </p>
                <p>
                    <label>Артикул</label>
                    <input type="text" name="article" value="<?= $edit['article'] ?? '' ?>" required>
                </p>
                <p>
                    <label>Категория</label>
                    <select name="cat">
                        <?php while ($c = $cats->fetch_assoc()) { ?>
                            <option value="<?= $c['id'] ?>" <?= ($edit && $edit['category_id']==$c['id']) ? 'selected' : '' ?>>
                                <?= $c['name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label>Производитель</label>
                    <input type="text" name="mfr" value="<?= $edit['manufacturer'] ?? '' ?>">
                </p>
                <p>
                    <label>Цена (₽)</label>
                    <input type="number" name="price" step="0.01" value="<?= $edit['price'] ?? '' ?>" required>
                </p>
                <p>
                    <label>Единица</label>
                    <input type="text" name="unit" value="<?= $edit['unit'] ?? 'шт' ?>">
                </p>
                <p>
                    <label>Остаток</label>
                    <input type="number" name="stock" value="<?= $edit['stock'] ?? '0' ?>">
                </p>
                <p>
                    <label>Описание</label>
                    <textarea name="desc" rows="3"><?= $edit['description'] ?? '' ?></textarea>
                </p>
                <p>
                    <label>
                        <input type="checkbox" name="is_new" <?= ($edit && $edit['is_new']) ? 'checked' : '' ?>>
                        Новинка
                    </label>
                    <label>
                        <input type="checkbox" name="is_sale" <?= ($edit && $edit['is_sale']) ? 'checked' : '' ?>>
                        Акция
                    </label>
                </p>

                <button class="btn-primary" type="submit">
                    <?php if ($edit) { ?>
                        Сохранить
                    <?php } else { ?>
                        Добавить
                    <?php } ?>
                </button>
            </form>

        <?php } elseif ($tab == 'cats') { ?>
            <?php // Список категорий с возможностью удаления ?>
            <table class="adm-table">
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Товаров</th>
                    <th>Действия</th>
                </tr>
                <?php while ($c = $cats->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= $c['id'] ?></td>
                        <td><?= $c['name'] ?></td>
                        <td><?= $c['n'] ?></td>
                        <td>
                            <a class="adm-act adm-act-del" href="?del_cat=<?= $c['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Добавить категорию</h3>
            <form method="post" class="adm-form">
                <input type="hidden" name="add_cat" value="1">
                <p>
                    <label>Название</label>
                    <input type="text" name="cat_name" required>
                </p>
                <button class="btn-primary" type="submit">Добавить</button>
            </form>

        <?php } elseif ($tab == 'users') {

            // Получаем всех пользователей с информацией о роли
            $sql = "SELECT `users`.*, `roles`.`role`
                    FROM `users`
                    LEFT JOIN `roles` ON `users`.`role_id` = `roles`.`id`
                    ORDER BY `users`.`id` DESC";
            $users = $link->query($sql);
        ?>
            <?php // Список зарегистрированных пользователей ?>
            <table class="adm-table">
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Логин</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Компания</th>
                    <th>Роль</th>
                    <th>Действия</th>
                </tr>
                <?php while ($u = $users->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= $u['fullname'] ?></td>
                        <td><?= $u['login'] ?></td>
                        <td><?= $u['email'] ?></td>
                        <td><?= $u['phone'] ?></td>
                        <td><?= $u['company'] ?? '—' ?></td>
                        <td><?= $u['role'] ?></td>
                        <td>
                            <?php if ($u['role_id'] != 2) { ?>
                                <a class="adm-act adm-act-del" href="?del_user=<?= $u['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
                            <?php } else { ?>
                                Защищён
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } elseif ($tab == 'messages') {

            // Получаем все сообщения и заявки от пользователей
            $sql = "SELECT * FROM `messages` ORDER BY `created_at` DESC";
            $msgs = $link->query($sql);
        ?>
            <?php // Список сообщений и заявок на дилерство ?>
            <table class="adm-table">
                <tr>
                    <th>Тип</th>
                    <th>Имя</th>
                    <th>Компания</th>
                    <th>Контакты</th>
                    <th>Сообщение</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
                <?php while ($m = $msgs->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?php if ($m['type'] == 'dealer') { ?>
                                Дилер
                            <?php } else { ?>
                                Контакт
                            <?php } ?>
                        </td>
                        <td><?= $m['name'] ?></td>
                        <td><?= $m['company'] ?></td>
                        <td>
                            <?= $m['phone'] ?>
                            <?php if ($m['email']) { ?>
                                <br><?= $m['email'] ?>
                            <?php } ?>
                        </td>
                        <td><?= $m['message'] ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($m['created_at'])) ?></td>
                        <td>
                            <a class="adm-act adm-act-del" href="?tab=messages&del_msg=<?= $m['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } ?>

        </div>
    </div>
</div>

</body>
</html>
