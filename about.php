<?php
    include "components/core.php";
    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a>
        <span class="sep">›</span>
        <span class="current">О компании</span>
    </div>
</div>

<div class="about-hero">
    <div class="container">
        <h1>О компании</h1>
        <p>ООО «Торговый Дом «Бенефит» — официальное торговое предприятие холдинга BENEFIT GROUP</p>
    </div>
</div>

<div class="about-content">
    <div class="container">

        <?php // История и миссия ?>
        <div class="about-section">
            <h2>История и миссия</h2>
            <p>Холдинг BENEFIT GROUP основан в 2011 году в Омске. Первым предприятием стал лакокрасочный завод, выпускающий продукцию под торговой маркой BENEFIT.</p>
            <p>Торговый дом BENEFIT создан для обеспечения рынка строительными материалами и крепежом высокого качества. Мы предлагаем более 3000 наименований товаров от ведущих российских и европейских производителей.</p>
            <p>Наша миссия — быть надёжным поставщиком для строительных компаний, монтажников и частных покупателей Омска и Западной Сибири.</p>
        </div>

        <?php // Баннер: лакокрасочное производство ?>
        <div class="about-banner">
            <img src="./img/about-paint-factory.png" alt="Лакокрасочное производство BENEFIT">
            <div class="about-banner-caption">
                <span class="about-banner-label">Собственное производство</span>
                <span class="about-banner-title">Лакокрасочный завод BENEFIT</span>
            </div>
        </div>

        <?php // Цифры о компании ?>
        <div class="about-stats-grid">
            <div class="about-stat-card"><div class="about-stat-num">2011</div><div class="about-stat-label">год основания холдинга</div></div>
            <div class="about-stat-card"><div class="about-stat-num">7</div><div class="about-stat-label">предприятий в холдинге</div></div>
            <div class="about-stat-card"><div class="about-stat-num">500+</div><div class="about-stat-label">постоянных клиентов</div></div>
            <div class="about-stat-card"><div class="about-stat-num">6000</div><div class="about-stat-label">м² складских площадей</div></div>
        </div>

        <?php // Баннер: сырьевая база / карьер ?>
        <div class="about-banner">
            <img src="./img/about-quarry.png" alt="Сырьевая база BENEFIT">
            <div class="about-banner-caption">
                <span class="about-banner-label">Сырьевая база</span>
                <span class="about-banner-title">Собственная добыча минерального сырья</span>
            </div>
        </div>

        <?php // Реквизиты ?>
        <div class="about-section">
            <h2>Реквизиты компании</h2>
            <table class="req-table">
                <tr><td>Полное наименование</td><td>ООО «Торговый Дом «Бенефит»</td></tr>
                <tr><td>ИНН</td><td>5507297622</td></tr>
                <tr><td>КПП</td><td>550701001</td></tr>
                <tr><td>ОГРН</td><td>1245500002219</td></tr>
                <tr><td>Юр. адрес</td><td>644123, г. Омск, ул. Бульвар архитекторов д.3/8 кв.234</td></tr>
                <tr><td>Факт. адрес</td><td>г. Омск, ул. 3-я Кулундинская, 1/1</td></tr>
                <tr><td>Телефон</td><td><a href="tel:83812501040">8 (3812) 50-10-40</a></td></tr>
                <tr><td>Email</td><td><a href="mailto:tdbenefit@mail.ru">tdbenefit@mail.ru</a></td></tr>
            </table>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
