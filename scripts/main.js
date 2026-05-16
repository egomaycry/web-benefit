// ============================================================
// main.js - клиентский JavaScript для всего сайта BENEFIT
// Использует jQuery и плагин jQuery.mask (подключены в шапке)
// ============================================================


// ===== Маска для телефонного поля =====
// Если на странице есть input с id="phone" - применяем к нему маску
// формата +7(XXX)-XXX-XX-XX (используется в профиле, регистрации)
$('#phone').mask('+7(999)-999-99-99');


// ===== Toast уведомления =====
// Показывает красивое всплывающее уведомление в правом верхнем углу.
// Параметры:
//   title   - крупный текст (заголовок)
//   message - мелкий текст под заголовком (можно не передавать)
function showToast(title, message) {
    // Если контейнер для тостов ещё не создан - создаём его в конце body
    if ($('.toast-container').length === 0) {
        $('body').append('<div class="toast-container"></div>');
    }

    // Создаём HTML тоста: иконка-галочка, заголовок, текст, крестик
    var $toast = $(
        '<div class="toast toast-success">' +
            '<div class="toast-icon">✓</div>' +
            '<div class="toast-content">' +
                '<div class="toast-title"></div>' +
                '<div class="toast-message"></div>' +
            '</div>' +
            '<button class="toast-close" type="button">×</button>' +
        '</div>'
    );

    // Подставляем текст (через .text() чтобы избежать XSS)
    $toast.find('.toast-title').text(title);
    $toast.find('.toast-message').text(message || '');

    // Добавляем тост в контейнер
    $('.toast-container').append($toast);

    // Анимация появления: даём CSS успеть применить начальное состояние,
    // потом добавляем класс toast-show - CSS-transition сделает плавное появление
    setTimeout(function() { $toast.addClass('toast-show'); }, 20);

    // Если пользователь кликнул по крестику - закрываем тост
    $toast.find('.toast-close').on('click', function() { hideToast($toast); });

    // Автозакрытие через 2.8 секунды
    setTimeout(function() { hideToast($toast); }, 2800);
}

// Плавно скрывает тост и удаляет его из DOM после анимации
function hideToast($toast) {
    $toast.removeClass('toast-show');           // запускаем CSS-анимацию ухода
    setTimeout(function() { $toast.remove(); }, 400);  // потом удаляем элемент
}


// ===== Добавление товара в корзину из карточки в каталоге =====
// event - событие клика (нужно чтобы отменить переход по ссылке-карточке)
// productId - id товара в БД
function addToCart(event, productId) {
    // Карточка товара - это ссылка <a>. Кнопка "+" внутри неё.
    // Отменяем переход на страницу товара и всплытие события дальше.
    event.preventDefault();
    event.stopPropagation();

    // Отправляем AJAX-запрос на cart_action.php
    $.get('cart_action.php?action=add&product_id=' + productId, function(data) {
        if (data.success) {
            // Обновляем счётчик товаров на иконке корзины в шапке
            $('.cart-badge').text(data.count);
            // Показываем уведомление
            showToast('Добавлено в корзину', 'Товар успешно добавлен');
        } else if (data.error == 'not_logged_in') {
            // Если пользователь не авторизован - отправляем на страницу входа
            window.location = 'login.php';
        }
    }, 'json');
}


// ===== Добавление товара в корзину со страницы товара (с указанием количества) =====
function addToCartDetail(productId) {
    // Берём количество из инпута на странице товара
    var qty = $('#detailQty').val();

    $.get('cart_action.php?action=add&product_id=' + productId + '&qty=' + qty, function(data) {
        if (data.success) {
            $('.cart-badge').text(data.count);
            showToast('Добавлено в корзину', qty + ' шт. товара добавлено');
        } else if (data.error == 'not_logged_in') {
            window.location = 'login.php';
        }
    }, 'json');
}


// ===== Изменение количества на странице товара (кнопки +/-) =====
// delta = +1 или -1
function changeQty(delta) {
    var input = $('#detailQty');
    var val = parseInt(input.val()) + delta;
    if (val < 1) val = 1;  // не даём уйти ниже 1
    input.val(val);
}


// ===== Изменение количества товара в корзине =====
// cartId - id записи в таблице cart
// delta  - +1 или -1
// price  - цена за единицу (нужно чтобы пересчитать сумму по позиции)
function updateQty(cartId, delta, price) {
    var input = $('#qty-' + cartId);
    var val = parseInt(input.val()) + delta;
    if (val < 1) val = 1;
    input.val(val);

    // Отправляем новое количество на сервер
    $.get('cart_action.php?action=update&cart_id=' + cartId + '&qty=' + val, function(data) {
        // Обновляем сумму по этой позиции
        $('#sum-' + cartId).text((price * val) + ' ₽');
        // И общую сумму корзины
        updateCartTotal();
    }, 'json');
}


// ===== Удаление товара из корзины =====
function removeItem(cartId) {
    $.get('cart_action.php?action=remove&cart_id=' + cartId, function(data) {
        // Убираем строку товара со страницы
        $('#cart-row-' + cartId).remove();
        // Обновляем счётчик в шапке
        $('.cart-badge').text(data.count);
        // Пересчитываем общую сумму
        updateCartTotal();
    }, 'json');
}


// ===== Пересчёт общей суммы корзины =====
// Складывает все суммы по позициям и обновляет отображение в двух местах
function updateCartTotal() {
    var total = 0;
    // Проходим по всем элементам с классом .cart-item-total
    $('.cart-item-total').each(function() {
        total += parseInt($(this).text()) || 0;
    });
    $('#cart-total').text(total + ' ₽');         // в строке "Итого"
    $('#cart-total-big').text(total + ' ₽');     // в сводке справа
}


// ===== Добавление/удаление из избранного =====
// btn - сама кнопка, чтобы поменять её текст
function toggleFavorite(productId, btn) {
    $.get('cart_action.php?action=favorite&product_id=' + productId, function(data) {
        if (data.success) {
            // Меняем текст на кнопке в зависимости от результата
            $(btn).text(data.in_favorite ? 'В избранном' : 'В избранное');
            // Показываем уведомление
            showToast(
                data.in_favorite ? 'Добавлено в избранное' : 'Удалено из избранного',
                ''
            );
        } else if (data.error == 'not_logged_in') {
            window.location = 'login.php';
        }
    }, 'json');
}


// ===== Переключение вкладок на странице товара =====
// (Описание / Характеристики / Доставка)
// btn   - сама кнопка-вкладка (чтобы пометить её активной)
// tabId - id блока с контентом, который нужно показать
function switchTab(btn, tabId) {
    // Снимаем active у всех кнопок и контента
    $('.tab-btn').removeClass('active');
    $('.tab-content').removeClass('active');
    // Ставим active на нажатую кнопку и нужный блок
    $(btn).addClass('active');
    $('#tab-' + tabId).addClass('active');
}
