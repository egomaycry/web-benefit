<?php // Закрываем тег <main>, который был открыт в header.php ?>
</main>

<?php // ===== Подвал сайта ===== ?>
<footer class="site-footer">
    <div class="container">

        <?php // Сетка из 4 колонок: о компании + 3 списка ссылок ?>
        <div class="footer-grid">

            <?php // Колонка 1: лого и краткое описание ?>
            <div class="footer-about">
                <div class="footer-logo">
                    <img src="./img/logo-td.svg" alt="Торговый Дом BENEFIT">
                </div>
                <p>ООО «Торговый Дом «Бенефит» — официальное торговое предприятие холдинга BENEFIT GROUP. Строительный крепеж и стройматериалы оптом и в розницу.</p>
            </div>

            <?php // Колонка 2: разделы каталога ?>
            <div class="footer-col">
                <h4>Каталог</h4>
                <ul>
                    <li><a href="catalog.php">Анкеры</a></li>
                    <li><a href="catalog.php">Дюбельная техника</a></li>
                    <li><a href="catalog.php">Саморезы / Шурупы</a></li>
                    <li><a href="catalog.php">Метрический крепеж</a></li>
                    <li><a href="catalog.php">Все категории →</a></li>
                </ul>
            </div>

            <?php // Колонка 3: информационные страницы ?>
            <div class="footer-col">
                <h4>Компания</h4>
                <ul>
                    <li><a href="about.php">О компании</a></li>
                    <li><a href="enterprises.php">Предприятия</a></li>
                    <li><a href="dealers.php">Дилерам</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                </ul>
            </div>

            <?php // Колонка 4: контактная инфа ?>
            <div class="footer-col">
                <h4>Контакты</h4>
                <ul>
                    <li>г. Омск, ул. 3-я Кулундинская, 1/1</li>
                    <li><a href="tel:83812501040">8(3812) 50-10-40</a></li>
                    <li><a href="mailto:tdbenefit@mail.ru">tdbenefit@mail.ru</a></li>
                </ul>
            </div>
        </div>

        <?php // Нижняя полоса: копирайт. date('Y') возвращает текущий год - чтобы не править вручную каждый год ?>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> ООО «Торговый Дом «Бенефит». ИНН 5507297622</p>
            <p>Политика конфиденциальности</p>
        </div>
    </div>
</footer>

<?php // ===== Подключение JavaScript-библиотек и скриптов в самом конце страницы ===== ?>

<?php // jQuery - используется почти везде ($('.cart-badge'), $.get и т.д.) ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<?php // Плагин для масок ввода (используется для телефонного поля) ?>
<script src="https://cdn.jsdelivr.net/npm/jquery.maskedinput@1.4.1/src/jquery.maskedinput.js"></script>

<?php // Наш собственный скрипт со всеми функциями сайта ?>
<script src="./scripts/main.js"></script>
</body>
</html>
