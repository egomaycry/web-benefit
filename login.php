<?php
    include "components/core.php";

    // Если форма входа отправлена
    if ($_POST) {
        $login = $_POST['login'];
        $password = $_POST['password'];

        // Ищем пользователя в базе данных по логину и паролю
        $sql = "SELECT * FROM `users` WHERE `login` = '$login' AND `password` = '$password'";
        $users = $link->query($sql);

        if ($users->num_rows != 0) {
            // Пользователь найден - сохраняем его данные в сессию
            $user = $users->fetch_assoc();
            $_SESSION['user'] = [
                'id'   => $user['id'],
                'role' => $user['role_id'],
                'name' => $user['fullname'],
            ];
            header("Location: index.php");
            exit;
        } else {
            // Пользователь не найден - показываем ошибку
            $error = "Неверный логин или пароль";
        }
    }

    include "components/header.php";
?>

<?php // Страница входа в личный кабинет ?>
<div class="auth-page">
    <div class="container">
        <div class="auth-page-head">
            <h1>Вход в личный кабинет</h1>
            <p>Введите логин и пароль для доступа к кабинету</p>
        </div>

        <div class="auth-page-form">
            <div class="auth-card">
                <h2>Войти</h2>
                <p class="auth-sub">Введите данные вашей учётной записи</p>

                <form action="" method="post">
                    <p>
                        <label for="login">Логин</label>
                        <input type="text" name="login" id="login" required>
                    </p>
                    <p>
                        <label for="password">Пароль</label>
                        <input type="password" name="password" id="password" required>
                    </p>

                    <?php if (isset($error)) { ?>
                        <p class="form-error"><?= $error ?></p>
                    <?php } ?>

                    <button class="btn-primary" type="submit">Войти в кабинет</button>

                    <p class="form-bottom">
                        Нет аккаунта? <a href="reg.php">Зарегистрироваться</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
