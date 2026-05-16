<?php
// ============================================================
// cab_sidebar.php - боковое меню личного кабинета
// Используется на страницах: cabinet.php, favorites.php, profile.php
// Перед подключением должны быть установлены:
//   $user   - данные текущего пользователя (массив)
//   $active - какой пункт меню подсветить ('orders' / 'favs' / 'profile')
// ============================================================
?>
<div class="cab-sidebar">

    <?php // Блок с аватаром и именем пользователя ?>
    <div class="cab-user-block">
        <?php // Аватар - первая буква имени в кружке (mb_substr - для корректной работы с кириллицей) ?>
        <div class="cab-avatar"><?= mb_substr($user['fullname'], 0, 1) ?></div>
        <div>
            <div class="cab-name"><?= $user['fullname'] ?></div>
            <div class="cab-email"><?= $user['email'] ?></div>
        </div>
    </div>

    <?php // Пункты меню. Класс active ставим на текущий пункт (по переменной $active) ?>
    <div class="cab-menu-block">
        <ul class="cab-menu">
            <li><a href="cabinet.php"   class="<?= $active=='orders'   ? 'active' : '' ?>">Мои заказы</a></li>
            <li><a href="favorites.php" class="<?= $active=='favs'     ? 'active' : '' ?>">Избранное</a></li>
            <li><a href="profile.php"   class="<?= $active=='profile'  ? 'active' : '' ?>">Профиль</a></li>
            <li class="exit"><a href="logout.php">Выйти</a></li>
        </ul>
    </div>
</div>

