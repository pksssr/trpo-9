# Практическая работа №9 — PHP MVC интернет-магазин: корзина и Session

Добавлена корзина на PHP session. В сессии хранятся только пары `product_id => quantity`; названия и цены каждый раз получаются из `ProductRepository`. Все изменения выполняются POST, затем сервер отвечает redirect (POST / Redirect / GET).

## Запуск
PHP 8.1+: `php -S 127.0.0.1:8000 -t public public/router.php`, затем http://127.0.0.1:8000.

## Проверка
`php tests/run.php` проигрывает все последовательности из `dataset/cart_scenarios.json`, проверяет количества и итог. PHP lint: `find src public views -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Маршруты
- `GET /catalog` — каталог и формы добавления.
- `GET /cart` — корзина, включая пустое состояние.
- `POST /cart/add` — добавить товар.
- `POST /cart/update` — задать количество 1–99.
- `POST /cart/remove` — удалить позицию.

`CartService` проверяет ID товара, нормализует старое состояние сессии, считает количество, стоимость позиции и сумму корзины. Общий layout показывает счётчик. Flash-сообщение отображается один раз и удаляется после вывода.
