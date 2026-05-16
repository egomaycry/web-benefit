<?php
    include "components/core.php";

    // Если форма регистрации отправлена
    if ($_POST) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $company = $_POST['company'];

        // Проверяем что пользователь с таким логином ещё не существует
        $sql = "SELECT * FROM `users` WHERE `login` = '$login'";
        $users = $link->query($sql);

        if ($users->num_rows == 0) {
            // Логин свободен - добавляем нового пользователя
            $companyValue = "NULL";
            if (!empty($company)) {
                $companyValue = "'$company'";
            }

            $sql = "INSERT INTO `users` (`fullname`, `email`, `login`, `password`, `phone`, `company`)
                    VALUES ('$fullname', '$email', '$login', '$password', '$phone', $companyValue)";
            $link->query($sql);

            header("Location: login.php");
            exit;
        } else {
            // Логин уже занят
            $error = "Пользователь с таким логином уже существует";
        }
    }

    include "components/header.php";
?>

<?php // Страница регистрации нового пользователя ?>
<div class="auth-page">
    <div class="container">
        <div class="auth-page-head">
            <h1>Регистрация</h1>
            <p>Создайте аккаунт для удобных покупок и отслеживания заказов</p>
        </div>

        <div class="auth-page-form">
            <div class="auth-card">
                <h1>Регистрация</h1>
                <p class="auth-sub">Создайте аккаунт для удобных покупок</p>

                <form action="" method="post">
                    <p>
                        <label for="fullname">ФИО</label>
                        <input type="text" name="fullname" id="fullname" pattern="[А-Яа-яЁё\s]+" required>
                    </p>
                    <p>
                        <label for="login">Логин</label>
                        <input type="text" name="login" id="login" required>
                    </p>
                    <p>
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required>
                    </p>
                    <p>
                        <label for="phone">Телефон</label>
                        <input type="text" name="phone" id="phone" placeholder="+7(000)-000-0000" required>
                    </p>
                    <p>
                        <label for="company">Компания (необязательно)</label>
                        <input type="text" name="company" id="company">
                    </p>
                    <p>
                        <label for="password">Пароль</label>
                        <input type="password" name="password" id="password" minlength="6" required>
                    </p>

                    <?php if (isset($error)) { ?>
                        <p class="form-error"><?= $error ?></p>
                    <?php } ?>

                    <button class="btn-primary" type="submit">Зарегистрироваться</button>

                    <p class="form-bottom">
                        Уже есть аккаунт? <a href="login.php">Войти</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
