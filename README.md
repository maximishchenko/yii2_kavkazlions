# РОО ДЮСШЕ Львы Кавказа

## Установка

1. Клонировать репозиторий

```shell
git clone git@github.com:maximishchenko/yii2_kavkazlions.git
```

2. Установить зависимости `composer`
```shell
composer install
```

3. Произвести инициализацию окружения

```shell
php init --env=Development --overwrite=All
```

> [!INFO]
> Добавить параметры подключения к БД MySQL в файл `common\config\main-local.php`

4. Запустить применение миграций БД

```shell
php yii migrate
```

## Подготовка окружения разработки (OSPanel 6)

### Добавление проекта в OSPanel

Необходимо создать файл `.osp/project.ini` в корне каталога проекта со следующим содержанием:

```
[kavkazlions.local]

http_engine = Apache
node_engine = 
php_engine  = PHP-8.4
```

> В примере используется web-сервер Apache и PHP версии 8.4


При заполнении параметров подключения к БД в файле `common\config\main-local.php` необходимо указывать адрес хоста MySQL

> [!INFO]
> 
> В примере используются следующие параметры:
> 1. Имя хоста для подключения БД: `mysql-8.4.local`
> 2. Имя БД: `kavkazlions`
> 3. Имя пользователя БД: `root`
> 4. Пароль пользователя БД: `password`

```php
<?php

return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => 'mysql:host=mysql-8.4.local;dbname=kavkazlions',
            'username' => 'root',
            'password' => 'password',
            'charset' => 'utf8',
        ],
        ...
    ],
];
```

### Карты соревнований и залов

Главная страница, афиша и контакты используют JavaScript API Яндекс Карт 3.0.
Координаты городов берутся из таблицы events, координаты залов — из контактов.
На главной странице скрипт Яндекса загружается один раз для обеих карт.
Кнопка «Построить маршрут» открывает Яндекс Карты в новой вкладке.

Для публичного сайта используйте [бесплатный доступ](https://yandex.ru/legal/maps_api/ru/) к JavaScript API.
Сохраните доступными логотип, ссылки и уведомления Яндекса.
При ограничении ключа по домену проверьте список [разрешённых доменов](https://yandex.ru/maps-api/docs/js-api/limit.html).

Ключ Яндекс Карт задаётся в настройке mapApiKey. Источник координат — [GeoNames](https://www.geonames.org/) ([CC BY 4.0](https://creativecommons.org/licenses/by/4.0/)).

1. Примените миграции командой `php yii migrate`.
2. [Зарегистрируйтесь в GeoNames](https://www.geonames.org/create-account), подтвердите почту и проверьте доступ к бесплатным веб-сервисам в [профиле](https://www.geonames.org/user/me).
3. Укажите логин в переменной окружения GEONAMES_USERNAME либо добавьте элемент 'geonamesUsername' => 'ваш_логин' в массив common/config/params-local.php. Для HTTPS-запросов нужен PHP cURL.
4. Выполните `php yii events/geocode` для существующих записей. Повторный запуск обрабатывает только мероприятия без полной пары координат, включая неактивные.

В поле места указывайте название города, например «г. Минеральные Воды».
При создании или смене города админка ищет координаты среди сохранённых мероприятий, затем в GeoNames.
Если город не найден однозначно или сервис недоступен, мероприятие остаётся в афише без метки.
После восстановления доступа повторите команду заполнения.

### Запуск тестов

```shell
vendor/bin/codecept run --env php-builtin
```