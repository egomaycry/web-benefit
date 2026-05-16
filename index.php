<?php
    include "components/core.php";

    // Получаем все категории для отображения на главной
    $sql = "SELECT * FROM `categories` ORDER BY `id`";
    $cats = $link->query($sql);

    // Получаем 4 популярных товара (с названиями категорий)
    $sql = "SELECT `products`.*, `categories`.`name` AS cat_name
            FROM `products`
            LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
            ORDER BY `products`.`id` LIMIT 4";
    $popular = $link->query($sql);

    include "components/header.php";
?>

<?php // Главный баннер на главной странице ?>
<section class="hero">
    <div class="hero-inner">
        <div>
            <span class="hero-label">Торговый Дом · Омск</span>
            <h1>Строительный <span>крепёж</span> и стройматериалы</h1>
            <p>Более <strong>3000 наименований</strong> крепежа и стройматериалов. Оптовые поставки, доставка по Омску и области.</p>
            <div class="hero-btns">
                <a class="btn-primary" href="catalog.php">Смотреть каталог</a>
                <a class="btn-outline" href="contacts.php">Связаться с нами</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-card"><div class="stat-num">3000+</div><div class="stat-label">наименований</div></div>
            <div class="stat-card"><div class="stat-num">500+</div><div class="stat-label">постоянных клиентов</div></div>
            <div class="stat-card"><div class="stat-num">10+</div><div class="stat-label">лет работы</div></div>
            <div class="stat-card"><div class="stat-num">6000м²</div><div class="stat-label">складских площадей</div></div>
        </div>
    </div>
</section>

<?php // Секция с категориями товаров ?>
<section class="categories-section">
    <div class="container">
        <div class="section-head">
            <div class="pre-title">Каталог</div>
            <h2>Категории <span>товаров</span></h2>
        </div>
        <div class="cat-grid">
            <?php while ($cat = $cats->fetch_assoc()) { ?>
                <a class="cat-card" href="catalog.php?cat=<?= $cat['id'] ?>">
                    <div class="cat-name"><?= $cat['name'] ?></div>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<?php // Секция с популярными товарами ?>
<section class="products-section">
    <div class="container">
        <div class="products-header">
            <h2>Популярные товары</h2>
            <a class="view-all" href="catalog.php">Все товары →</a>
        </div>
        <div class="product-grid">
            <?php while ($p = $popular->fetch_assoc()) { ?>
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
                            <?php if ($p['is_new']) { ?>
                                <span class="badge-new">Новый</span>
                            <?php } ?>
                            <?php if ($p['is_sale']) { ?>
                                <span class="badge-sale">Акция</span>
                            <?php } ?>
                        </div>
                        <div class="product-art">Арт: <?= $p['article'] ?></div>
                        <div class="product-footer">
                            <div class="product-price">
                                <?= $p['price'] ?> <span class="rub">₽/<?= $p['unit'] ?></span>
                            </div>
                            <button class="add-cart-btn" onclick="addToCart(event, <?= $p['id'] ?>)">+</button>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<?php // Секция преимуществ работы с нами ?>
<section class="advantages-section">
    <div class="container">
        <div class="section-head">
            <div class="pre-title">Почему мы</div>
            <h2>Преимущества <span>работы с нами</span></h2>
        </div>
        <div class="advantages-grid">
            <div class="adv-card">
                <div class="adv-title">Конкурентные цены</div>
                <div class="adv-text">Прямые поставки от производителей. Оптовые скидки от объёма заказа</div>
            </div>
            <div class="adv-card">
                <div class="adv-title">Гарантия качества</div>
                <div class="adv-text">Вся продукция сертифицирована. Работаем с проверенными производителями</div>
            </div>
            <div class="adv-card">
                <div class="adv-title">Быстрая доставка</div>
                <div class="adv-text">Доставка по Омску в день заказа. Отправка в регионы от 1–3 дней</div>
            </div>
            <div class="adv-card">
                <div class="adv-title">Документооборот</div>
                <div class="adv-text">Работаем с НДС и без НДС. Полный пакет закрывающих документов</div>
            </div>
        </div>
    </div>
</section>

<?php // Секция с предприятиями холдинга ?>
<section class="enterprises-section">
    <div class="container">
        <div class="section-head">
            <div class="pre-title">Холдинг BENEFIT GROUP</div>
            <h2>Предприятия <span>холдинга</span></h2>
        </div>
        <div class="ent-grid">
            <div class="ent-card">
                <div class="ent-img"><img src="./img/logo-paint.svg" alt="Лакокрасочный завод"></div>
                <div class="ent-body">
                    <div class="ent-name">Лакокрасочный завод BENEFIT</div>
                    <div class="ent-desc">Производство ЛКМ. Европейское качество.</div>
                    <a class="ent-link" href="enterprises.php">Подробнее →</a>
                </div>
            </div>
            <div class="ent-card">
                <div class="ent-img"><img src="./img/logo-logistic.svg" alt="Бенефит-Логистик"></div>
                <div class="ent-body">
                    <div class="ent-name">Бенефит-Логистик</div>
                    <div class="ent-desc">Транспортная компания. Грузоперевозки по Омску и регионам.</div>
                    <a class="ent-link" href="enterprises.php">Подробнее →</a>
                </div>
            </div>
            <div class="ent-card">
                <div class="ent-img"><img src="./img/logo-furniture.svg" alt="Бенефит-Комфорт"></div>
                <div class="ent-body">
                    <div class="ent-name">Бенефит-Комфорт</div>
                    <div class="ent-desc">Мебельная фабрика. Корпусная и мягкая мебель.</div>
                    <a class="ent-link" href="enterprises.php">Подробнее →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php // Баннер для дилеров внизу ?>
<section class="dealers-section">
    <div class="container">
        <div class="dealers-banner">
            <div>
                <h2>Станьте дилером BENEFIT</h2>
                <p>Эксклюзивные оптовые условия и приоритетная отгрузка.</p>
            </div>
            <a class="btn-white" href="dealers.php">Стать дилером</a>
        </div>
    </div>
</section>

<?php include "components/footer.php"; ?>
