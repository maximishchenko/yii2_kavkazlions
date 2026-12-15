<?php

declare(strict_types=1);

namespace frontend\modules\seo\models;

use common\modules\seo\models\RedirectCodes;
use common\modules\seo\models\Redirects as CommonRedirects;
use frontend\modules\seo\models\query\RedirectsQuery;
use yii\web\Request;
use yii\web\Response;

class Redirects extends CommonRedirects
{
    public static function find(): RedirectsQuery
    {
        return (new RedirectsQuery(get_called_class()))->active();
    }

    public static function redirectIfNeeded(Request $request, Response $response): bool
    {
        $path = explode('?', $request->url, 2)[0];
        $redirect = static::find()->andWhere(['source_url' => $path])->one();

        if ($redirect === null || $redirect->source_url !== $path) {
            return false;
        }

        $destination = $redirect->destination_url;
        $code = RedirectCodes::tryFrom((int) $redirect->redirect_code);
        if ($code === null || $destination === $path || !preg_match('~^/(?!/)[^?#\s\\\\]*$~D', $destination)) {
            return false;
        }

        $response->redirect($destination, $code->value);
        return true;
    }
}
