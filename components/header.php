<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php // Подключаем шрифты Montserrat (заголовки) и Inter (основной текст) с Google Fonts ?>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <?php // Основная таблица стилей сайта ?>
    <link rel="stylesheet" href="./styles/style.css">

    <title>Торговый Дом BENEFIT</title>
</head>
<body>

<?php // ===== Шапка сайта ===== ?>
<header class="site-header">

    <?php // Верхняя тонкая полоса с адресом, телефоном и режимом работы ?>
    <div class="header-top">
        <div class="header-top-inner">
            <span>г. Омск, ул. 3-я Кулундинская, 1/1</span>
            <span>
                <a href="mailto:tdbenefit@mail.ru">tdbenefit@mail.ru</a>
                |
                <a href="tel:83812501040">8(3812) 50-10-40</a>
                |
                Пн–Пт: 9:00–18:00
            </span>
        </div>
    </div>

    <?php // Основной блок шапки: логотип + поиск + кнопки авторизации/корзины ?>
    <div class="header-main">

        <?php // Логотип (ссылка на главную) ?>
        <a class="logo-block" href="index.php">
            <img src="./img/logo-holding.svg" alt="BENEFIT GROUP">
        </a>

        <?php // Форма поиска по сайту - отправляет GET-запрос на search.php?q=... ?>
        <form class="header-search" action="search.php" method="get">
            <input type="text" name="q" placeholder="Поиск товаров (саморезы, анкеры, крепеж...)">
            <button type="submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </form>

        <?php // Кнопки справа в шапке - разный набор для гостей и авторизованных ?>
        <div class="header-actions">
            <?php if (!isset($_SESSION['user'])) { ?>
                <?php // === Меню для НЕ авторизованных пользователей: Войти / Регистрация === ?>
                <a class="icon-btn" href="login.php">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Войти
                </a>
                <a class="icon-btn" href="reg.php">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    Регистрация
                </a>
            <?php } else { ?>
                <?php // === Меню авторизованного пользователя: Кабинет / Корзина / (Админ) / Выйти === ?>
                <a class="icon-btn" href="cabinet.php">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Кабинет
                </a>
                <a class="icon-btn" href="cart.php">
                    <span class="cart-icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <?php
                        // Считаем количество позиций в корзине пользователя - выводим красный кружок на иконке
                        $userId = $_SESSION['user']['id'];
                        $result = $link->query("SELECT COUNT(*) AS c FROM `cart` WHERE `user_id` = '$userId'");
                        $row = $result->fetch_assoc();
                        $cartCount = $row['c'];
                        ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    </span>
                    Корзина
                </a>
                <?php // Кнопка "Админ" показывается только если role_id = 2 (администратор) ?>
                <?php if ($_SESSION['user']['role'] == 2) { ?>
                    <a class="icon-btn" href="admin.php">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                        Админ
                    </a>
                <?php } ?>
                <a class="icon-btn" href="logout.php">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Выйти
                </a>
            <?php } ?>
        </div>
    </div>

    <?php // ===== Главное навигационное меню (под шапкой) ===== ?>
    <nav class="main-nav">
        <div class="nav-inner">

            <?php // Большая кнопка "Каталог товаров" - выделена цветом ?>
            <a class="nav-catalog-btn" href="catalog.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                Каталог товаров
            </a>

            <?php // Основные ссылки. basename($_SERVER['PHP_SELF']) - имя текущего файла ?>
            <?php // (например 'about.php'). Если совпадает - подсвечиваем как активный пункт. ?>
            <div class="nav-links">
                <a href="index.php"       <?= basename($_SERVER['PHP_SELF'])=='index.php'       ? 'class="active"' : '' ?>>Главная</a>
                <a href="catalog.php"     <?= basename($_SERVER['PHP_SELF'])=='catalog.php'     ? 'class="active"' : '' ?>>Товары</a>
                <a href="enterprises.php" <?= basename($_SERVER['PHP_SELF'])=='enterprises.php' ? 'class="active"' : '' ?>>Предприятия</a>
                <a href="dealers.php"     <?= basename($_SERVER['PHP_SELF'])=='dealers.php'     ? 'class="active"' : '' ?>>Дилерам</a>
                <a href="about.php"       <?= basename($_SERVER['PHP_SELF'])=='about.php'       ? 'class="active"' : '' ?>>О компании</a>
                <a href="contacts.php"    <?= basename($_SERVER['PHP_SELF'])=='contacts.php'    ? 'class="active"' : '' ?>>Контакты</a>
            </div>

            <?php // Контактная инфа справа в навигации ?>
            <div class="nav-contact">
                <strong>8 (3812) 50-10-40</strong><br>
                <span>Заказать звонок</span>
            </div>
        </div>
    </nav>
</header>

<?php // ===== Контейнер для основного контента страницы (закрывается в footer.php) ===== ?>
<main class="main-content">
