# Практическая работа 9. PHP MVC интернет-магазин: корзина, session и контроллер действий

Корзина учебного магазина: добавление товара из каталога, изменение количества, удаление, очистка, итоговая сумма, счётчик в шапке и одноразовые сообщения. Работа продолжает репозиторий работы 8 (состояние после ПР8 помечено тегом `pr08-done`).

## Технологии

- PHP 8.1 или новее (встроенный сервер, без Composer и фреймворков)
- HTML и CSS

## Запуск

```bash
git clone https://github.com/namulanga/trpo-pr09-student.git
cd trpo-pr09-Nandysheva
php -S localhost:8000 -t public
```

Откройте http://localhost:8000/catalog и нажмите «В корзину» у любого товара.

## Структура

```text
public/          index.php (точка входа), style.css, assets/
src/bootstrap.php  автозагрузка, helpers и session_start() — один раз для всех запросов
src/Core/        Router, RouteLoader, View, JsonFile, Flash, Money, helpers.php
src/Controller/  HomeController, CatalogController, CartController, ErrorController
src/Model/       Product, Category, CartLine, PageContent
src/Repository/  ProductRepository, CategoryRepository
src/Service/     CartService (вся логика корзины)
views/           layout.php, catalog/, cart/ (index, empty, add-form), 404, error
data/            products.json, categories.json, cart_scenarios.json, catalog_cases.csv, routes.csv, pages.json, products.json, cart_scenarios.json
tests/           проверки моделей, маршрутов, сценариев каталога и корзины
```

## Что хранится в session

В `$_SESSION['cart']` лежит только состояние пользователя: `id товара => количество`, например `[1 => 2, 3 => 1]`. Название и цена в session не копируются: `CartService` берёт их из `ProductRepository` при каждом показе корзины, поэтому цена всегда актуальна. В `$_SESSION['flash']` лежат сообщения, которые нужно показать один раз.

## Почему изменения выполняются через POST

Добавление, изменение и удаление меняют состояние, а GET-запрос должен только читать. Ссылку GET может открыть поисковый робот или браузер заранее, и корзина изменилась бы сама. После каждого POST контроллер отвечает redirect (303) на страницу, которую можно спокойно обновлять: обновление повторяет безопасный GET, а не отправку формы. Схема POST → redirect → GET.

## Где считается сумма

- Сумма строки: `CartLine::total()` (цена × количество).
- Итог: `CartService::total()` складывает суммы строк.
- Формат «8 400 ₽»: `Core\Money::format()`. Представления только выводят готовые значения.

## Маршруты (из routes.csv)

| Метод | Путь | Контроллер | Описание |
| --- | --- | --- | --- |
| GET | / | HomeController::index | главная |
| GET | /catalog | CatalogController::index | каталог, фильтр и сортировка |
| GET | /product?id=N | CatalogController::show | карточка товара |
| GET | /cart | CartController::show | корзина или «Корзина пуста» |
| POST | /cart/add | CartController::add | добавить 1 шт. и вернуться на страницу из `return_to` |
| POST | /cart/update | CartController::update | задать количество от 1 до 99 |
| POST | /cart/remove | CartController::remove | удалить позицию |
| POST | /cart/clear | CartController::clear | очистить корзину |
| GET | /about | HomeController::about | о магазине |
| любой другой | любой другой | ErrorController::notFound | 404 (в том числе GET /cart/add) |

## Использование dataset

- `data/products.json` — каталог. Первые четыре товара взяты из `dataset/products.json` (Книга, Курс, Мышь, Клавиатура).
- `data/cart_scenarios.json` — сценарии корзины, их прогоняет `tests/cart_scenarios_check.php`.
- `dataset/` — исходные файлы задания; тест сверяет суммы с ценами из `dataset/products.json`.

## Обработка ошибок

- Количество 0, отрицательное, нецелое или больше 99 отклоняется, корзина не меняется, показывается сообщение.
- Неизвестный товар не попадает в корзину.
- Прямой переход на `/cart` в новой session показывает «Корзина пуста» без предупреждений PHP.
- Чужой адрес в `return_to` игнорируется, возврат только на внутренние страницы сайта.

## Проверка

```bash
php tests/cart_scenarios_check.php
php -S localhost:8000 -t public &
php tests/routes_check.php
php tests/catalog_cases_check.php
php tests/cart_flow_check.php
```