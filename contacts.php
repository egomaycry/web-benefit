<?php
    include "components/core.php";

    $sent = false;

    // Если форма обратной связи отправлена
    if ($_POST) {
        if (!empty($_POST['contact_info'])) {
            $name = $_POST['name'];
            $contact = $_POST['contact_info'];
            $message = $_POST['message'];

            // Сохраняем сообщение в базу данных
            $sql = "INSERT INTO `messages` (`type`, `name`, `phone`, `message`)
                    VALUES ('contact', '$name', '$contact', '$message')";
            $link->query($sql);

            $sent = true;
        }
    }

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <span class="current">Контакты</span>
    </div>
</div>

<div class="about-hero">
    <div class="container">
        <h1>Контакты</h1>
        <p>Свяжитесь с нами любым удобным способом. Работаем в будние дни с 9:00 до 18:00.</p>
    </div>
</div>

<div class="container">
    <div class="contacts-grid">

        <div>
            <?php // Контактные данные компании ?>
            <div class="contact-card">
                <h3>ООО «Торговый Дом «Бенефит»</h3>
                <p><strong>Адрес:</strong><br>г. Омск, ул. 3-я Кулундинская, 1/1</p>
                <p><strong>Телефон:</strong><br><a href="tel:83812501040">8 (3812) 50-10-40</a></p>
                <p><strong>WhatsApp:</strong><br><a href="#">8-902-677-70-20</a></p>
                <p><strong>Email:</strong><br><a href="mailto:tdbenefit@mail.ru">tdbenefit@mail.ru</a></p>
                <p><strong>Режим работы:</strong><br>Пн–Пт: 9:00 – 18:00<br>Сб–Вс: выходной</p>
            </div>

            <?php // Форма обратной связи ?>
            <div class="contact-card">
                <h3>Написать нам</h3>
                <?php if ($sent) { ?>
                    <p class="form-success">Сообщение отправлено! Мы свяжемся с вами в ближайшее время.</p>
                <?php } else { ?>
                    <form action="" method="post">
                        <p>
                            <label>Ваше имя</label>
                            <input type="text" name="name">
                        </p>
                        <p>
                            <label>Телефон или Email</label>
                            <input type="text" name="contact_info" required>
                        </p>
                        <p>
                            <label>Сообщение</label>
                            <textarea name="message" rows="4"></textarea>
                        </p>
                        <button class="btn-primary" type="submit">Отправить</button>
                    </form>
                <?php } ?>
            </div>
        </div>

        <div>
            <?php // Карта с адресом ?>
            <div class="contact-card map-card">
                <iframe
                    src="https://www.openstreetmap.org/export/embed.html?bbox=73.2535%2C54.9613%2C73.2865%2C54.9777&amp;layer=mapnik&amp;marker=54.9695%2C73.2700"
                    width="100%"
                    height="340"
                    frameborder="0">
                </iframe>
                <div class="map-footer">
                    <span>г. Омск, ул. 3-я Кулундинская, 1/1</span>
                    <a href="https://www.openstreetmap.org/?mlat=54.9695&amp;mlon=73.2700#map=16/54.9695/73.2700" target="_blank">Открыть карту →</a>
                </div>
            </div>

            <?php // Реквизиты компании ?>
            <div class="contact-card">
                <h3>Реквизиты</h3>
                <table class="req-table">
                    <tr><td>Компания</td><td>ООО «Торговый Дом «Бенефит»</td></tr>
                    <tr><td>ИНН</td><td>5507297622</td></tr>
                    <tr><td>КПП</td><td>550701001</td></tr>
                    <tr><td>ОГРН</td><td>1245500002219</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
