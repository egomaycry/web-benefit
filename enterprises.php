<?php
    include "components/core.php";
    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a>
        <span class="sep">›</span>
        <span class="current">Предприятия холдинга</span>
    </div>
</div>

<div class="about-hero">
    <div class="container">
        <h1>Предприятия холдинга</h1>
        <p>BENEFIT GROUP — производственный холдинг, объединяющий 7 предприятий. Основан в 2011 году в Омске.</p>
    </div>
</div>

<div class="container ent-page">
    <div class="ent-full-grid">

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-paint.svg" alt="Лакокрасочный завод BENEFIT"></div>
            <div class="ent-body">
                <h3>Лакокрасочный завод BENEFIT</h3>
                <p>Производство ЛКМ под торговой маркой BENEFIT. Запущен в 2011 г. Европейское качество, прямые поставки сырья. Более 200 наименований красок, эмалей, грунтовок.</p>
                <a class="ent-link" href="#">benefit-omsk.ru →</a>
            </div>
        </div>

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-logistic.svg" alt="Бенефит-Логистик"></div>
            <div class="ent-body">
                <h3>Бенефит-Логистик</h3>
                <p>Транспортная компания. Грузоперевозки по Омску, Новосибирску и регионам России. Собственный парк автотранспорта, склады ответственного хранения.</p>
                <a class="ent-link" href="#">Подробнее →</a>
            </div>
        </div>

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-furniture.svg" alt="Бенефит-Комфорт"></div>
            <div class="ent-body">
                <h3>Бенефит-Комфорт</h3>
                <p>Мебельная фабрика. Корпусная и мягкая мебель под заказ и серийное производство.</p>
                <a class="ent-link" href="#">Подробнее →</a>
            </div>
        </div>

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-print.svg" alt="Бенефит-Принт"></div>
            <div class="ent-body">
                <h3>Бенефит-Принт</h3>
                <p>Типография. Цифровая и офсетная печать. Визитки, листовки, баннеры, буклеты.</p>
                <a class="ent-link" href="#">Подробнее →</a>
            </div>
        </div>

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-agro.svg" alt="Бенефит-Агро"></div>
            <div class="ent-body">
                <h3>Бенефит-Агро</h3>
                <p>Комбикормовый завод. Производство кормов для с/х животных. Собственные рецептуры.</p>
                <a class="ent-link" href="#">Подробнее →</a>
            </div>
        </div>

        <div class="ent-card ent-card-row">
            <div class="ent-img-placeholder"><img src="./img/logo-stroy.svg" alt="Бенефит-Строй"></div>
            <div class="ent-body">
                <h3>Бенефит-Строй</h3>
                <p>Строительная компания. Гражданское и промышленное строительство.</p>
                <a class="ent-link" href="#">Подробнее →</a>
            </div>
        </div>

        <?php // Текущая компания (этот сайт) ?>
        <div class="ent-card ent-card-row ent-card-featured">
            <div class="ent-img-placeholder"><img src="./img/logo-td.svg" alt="Торговый Дом BENEFIT"></div>
            <div class="ent-body">
                <h3>Торговый Дом BENEFIT <span class="this-site-badge">Этот сайт</span></h3>
                <p>Оптово-розничная торговля строительным крепежом и стройматериалами. Более 3000 наименований. ИНН 5507297622</p>
                <a class="ent-link" href="contacts.php">г. Омск, ул. 3-я Кулундинская, 1/1</a>
            </div>
        </div>

    </div>
</div>

<?php include "components/footer.php"; ?>
