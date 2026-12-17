<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\Slider as CommonSlider;
use frontend\models\query\SliderQuery;

class Slider extends CommonSlider
{
    public static function find(): SliderQuery
    {
        return new SliderQuery(get_called_class());
    }
}
