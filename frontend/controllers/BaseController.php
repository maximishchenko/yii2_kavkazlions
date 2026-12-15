<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\controllers\BaseController as CommonBaseController;
use frontend\modules\seo\models\Redirects;

abstract class BaseController extends CommonBaseController
{
    public function beforeAction($action): bool
    {
        return parent::beforeAction($action) && !Redirects::redirectIfNeeded($this->request, $this->response);
    }
}
