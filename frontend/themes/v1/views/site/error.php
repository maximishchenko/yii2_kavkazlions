<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\helpers\Url;

$code = $exception instanceof \yii\web\HttpException ? $exception->statusCode : 500;
$titles = [
    400 => 'Некорректный запрос',
    403 => 'Доступ запрещён',
    404 => 'Страница не найдена',
    500 => 'Внутренняя ошибка сервера',
    503 => 'Сервис временно недоступен',
];
$this->title = 'Ошибка ' . $code;
?>
<div class="error-page">
    <div class="error-page__code"><?= $code ?></div>
    <h1 class="error-page__title"><?= Html::encode($titles[$code] ?? $name) ?></h1>
    <p class="error-page__text">
        <?= $code === 404
            ? 'К сожалению, запрошенная страница не существует или была перемещена. Проверьте адрес или перейдите на главную страницу.'
            : Html::encode($message) ?>
    </p>
    <div class="error-page__actions">
        <a class="btn" href="<?= Url::home() ?>">На главную</a>
        <a class="btn btn--ghost" href="javascript:history.back()">Назад</a>
    </div>
    <?php if (defined('YII_DEBUG') && YII_DEBUG && $message !== ''): ?>
        <div class="error-page__message"><?= nl2br(Html::encode($message)) ?></div>
    <?php endif; ?>
</div>
