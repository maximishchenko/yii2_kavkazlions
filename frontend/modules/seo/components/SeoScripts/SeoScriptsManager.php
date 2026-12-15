<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoScripts;


use common\modules\seo\models\ScriptPositions;
use frontend\modules\seo\models\Scripts;
use yii\web\View;

class SeoScriptsManager
{
    private View $view;

    public function __construct(View $view)
    {
        $this->view = $view;
    }

    public function register(): self
    {
        if (($scripts = Scripts::find()->all()) !== null) {
            foreach ($scripts as $script) {
                $position = match ($script->position) {
                    ScriptPositions::BEFORE_END_HEAD->value => View::POS_HEAD,
                    ScriptPositions::AFTER_BEGIN_BODY->value => View::POS_BEGIN,
                    ScriptPositions::BEFORE_END_BODY->value => View::POS_END,
                };
                if (preg_match('~<(?:script|noscript|meta)(?:\s|>|/)~i', $script->code)) {
                    // Yii renders jsFiles as HTML at each supported position without wrapping it.
                    $this->view->jsFiles[$position][md5($script->code)] = $script->code;
                } else {
                    $this->view->registerJs($script->code, $position);
                }
            }
        }

        return $this;
    }
}
