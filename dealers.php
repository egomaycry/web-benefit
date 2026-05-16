<?php
    include "components/core.php";

    $sent = false;

    // Если форма заявки на дилерство отправлена
    if ($_POST) {
        if (!empty($_POST['company'])) {
            $company = $_POST['company'];
            $contact = $_POST['contact'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $message = $_POST['comment'];

            // Сохраняем заявку в базу данных
            $sql = "INSERT INTO `messages` (`type`, `name`, `company`, `phone`, `email`, `message`)
                    VALUES ('dealer', '$contact', '$company', '$phone', '$email', '$message')";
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
        <span class="current">Дилерам</span>
    </div>
</div>

<div class="dealers-hero">
    <div class="container">
        <h1>Стать дилером BENEFIT</h1>
        <p>Присоединяйтесь к нашей дилерской сети и получите выгодные условия сотрудничества.</p>
    </div>
</div>

<?php // Преимущества для дилеров ?>
<div class="dealers-benefits">
    <div class="container">
        <div class="section-head">
            <div class="pre-title">Преимущества</div>
            <h2>Что вы <span>получаете</span></h2>
        </div>
        <div class="dealers-b-grid">
            <div class="dealer-b-card">
                <div class="dealer-b-num">01</div>
                <h3>Оптовые цены</h3>
                <p>Специальные дилерские цены ниже рыночных на 15–25%. Дополнительные скидки от объёма закупок.</p>
            </div>
            <div class="dealer-b-card">
                <div class="dealer-b-num">02</div>
                <h3>Маркетинговая поддержка</h3>
                <p>Предоставление рекламных материалов, каталогов, брендированной продукции.</p>
            </div>
            <div class="dealer-b-card">
                <div class="dealer-b-num">03</div>
                <h3>Приоритетная отгрузка</h3>
                <p>Товар для дилеров отгружается в первую очередь. Резервирование склада под ваши заявки.</p>
            </div>
            <div class="dealer-b-card">
                <div class="dealer-b-num">04</div>
                <h3>Личный менеджер</h3>
                <p>Выделенный менеджер, который знает специфику вашего бизнеса.</p>
            </div>
            <div class="dealer-b-card">
                <div class="dealer-b-num">05</div>
                <h3>Отсрочка платежа</h3>
                <p>Для постоянных партнёров — отсрочка платежа до 30 дней.</p>
            </div>
            <div class="dealer-b-card">
                <div class="dealer-b-num">06</div>
                <h3>Обучение</h3>
                <p>Регулярное обучение по продукту, технические консультации, сертификаты дилера.</p>
            </div>
        </div>
    </div>
</div>

<?php // Форма заявки на дилерство ?>
<div class="dealer-form">
    <div class="container">
        <div class="dealer-form-inner">
            <h2>Оставить заявку на дилерство</h2>
            <p class="auth-sub">Заполните форму и наш менеджер свяжется с вами в течение 1 рабочего дня</p>

            <?php if ($sent) { ?>
                <p class="form-success">Заявка отправлена! Наш менеджер свяжется с вами в ближайшее время.</p>
            <?php } else { ?>
                <form action="" method="post">
                    <p>
                        <label>Компания</label>
                        <input type="text" name="company" required>
                    </p>
                    <p>
                        <label>Контактное лицо</label>
                        <input type="text" name="contact" required>
                    </p>
                    <p>
                        <label>Телефон</label>
                        <input type="tel" name="phone" id="phone" required>
                    </p>
                    <p>
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </p>
                    <p>
                        <label>Регион работы</label>
                        <input type="text" name="region">
                    </p>
                    <p>
                        <label>Комментарий</label>
                        <textarea name="comment" rows="3"></textarea>
                    </p>
                    <button class="btn-primary" type="submit">Отправить заявку</button>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
