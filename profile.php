<?php
    include "components/core.php";

    // Проверяем что пользователь авторизован
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $userId = $_SESSION['user']['id'];

    // Получаем данные пользователя из базы
    $sql = "SELECT * FROM `users` WHERE id = '$userId'";
    $result = $link->query($sql);
    $user = $result->fetch_assoc();

    // Если форма отправлена - обновляем данные
    if ($_POST) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $company = $_POST['company'];
        $passwordOld = $_POST['password_old'];
        $passwordNew = $_POST['password_new'];
        $passwordConfirm = $_POST['password_confirm'];

        // Если пользователь хочет сменить пароль
        if (!empty($passwordNew) && !empty($passwordOld)) {

            // Проверяем что текущий пароль введён правильно
            if ($passwordOld != $user['password']) {
                $error = "Неверный текущий пароль";
            }
            // Проверяем что новые пароли совпадают
            elseif ($passwordNew != $passwordConfirm) {
                $error = "Пароли не совпадают";
            }
            else {
                // Обновляем данные пользователя вместе с новым паролем
                $sql = "UPDATE `users` SET
                        fullname = '$fullname',
                        email    = '$email',
                        phone    = '$phone',
                        company  = '$company',
                        password = '$passwordNew'
                        WHERE id = '$userId'";
                $link->query($sql);
                $success = "Профиль и пароль обновлены";
            }
        } else {
            // Обновляем только данные без смены пароля
            $sql = "UPDATE `users` SET
                    fullname = '$fullname',
                    email    = '$email',
                    phone    = '$phone',
                    company  = '$company'
                    WHERE id = '$userId'";
            $link->query($sql);
            $success = "Профиль обновлён";
        }

        // Перечитываем данные пользователя после обновления
        $sql = "SELECT * FROM `users` WHERE id = '$userId'";
        $result = $link->query($sql);
        $user = $result->fetch_assoc();

        $_SESSION['user']['name'] = $user['fullname'];
    }

    include "components/header.php";
?>

<?php // Хлебные крошки ?>
<div class="breadcrumb">
    <div class="breadcrumb-inner">
        <a href="index.php">Главная</a> <span class="sep">›</span>
        <a href="cabinet.php">Кабинет</a> <span class="sep">›</span>
        <span class="current">Профиль</span>
    </div>
</div>

<div class="cabinet-page">
    <div class="container">
        <div class="cabinet-layout">

            <?php
                $active = 'profile';
                include "components/cab_sidebar.php";
            ?>

            <?php // Форма редактирования профиля ?>
            <div class="cabinet-content">
                <div class="cab-head"><h2>Профиль</h2></div>
                <div class="cab-body">

                    <?php if (isset($success)) { ?>
                        <p class="form-success"><?= $success ?></p>
                    <?php } ?>

                    <?php if (isset($error)) { ?>
                        <p class="form-error"><?= $error ?></p>
                    <?php } ?>

                    <form action="" method="post">
                        <h3>Основные данные</h3>
                        <p>
                            <label>ФИО</label>
                            <input type="text" name="fullname" value="<?= $user['fullname'] ?>" required>
                        </p>
                        <p>
                            <label>Логин</label>
                            <input type="text" value="<?= $user['login'] ?>" disabled>
                        </p>
                        <p>
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $user['email'] ?>" required>
                        </p>
                        <p>
                            <label>Телефон</label>
                            <input type="text" name="phone" id="phone" value="<?= $user['phone'] ?>" required>
                        </p>
                        <p>
                            <label>Компания</label>
                            <input type="text" name="company" value="<?= $user['company'] ?>">
                        </p>

                        <h3>Смена пароля</h3>
                        <p>
                            <label>Текущий пароль</label>
                            <input type="password" name="password_old">
                        </p>
                        <p>
                            <label>Новый пароль</label>
                            <input type="password" name="password_new" minlength="6">
                        </p>
                        <p>
                            <label>Подтверждение</label>
                            <input type="password" name="password_confirm">
                        </p>

                        <button class="btn-primary" type="submit">Сохранить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
