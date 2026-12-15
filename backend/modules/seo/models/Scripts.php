<?php

declare(strict_types=1);

namespace backend\modules\seo\models;

use backend\modules\seo\models\query\ScriptsQuery;
use common\models\Sort;
use common\models\Status;
use common\modules\seo\models\ScriptPositions;
use common\modules\seo\models\Scripts as CommonScripts;
use Yii;
use yii\helpers\ArrayHelper;

class Scripts extends CommonScripts
{
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['name', 'position', 'code'], 'required'],
            [['name'], 'unique'],
            ['position', 'in', 'range' => array_keys(ScriptPositions::getScriptPositionsArray())],
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Script Name'),
            'position' => Yii::t('app', 'Script Position'),
            'code' => Yii::t('app', 'Script Code'),            
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Script Name Hint'),
            'position' => Yii::t('app', 'Script Position Hint'),
            'code' => Yii::t('app', 'Script Code Hint'),
        ]);
    }

    public static function find(): ScriptsQuery
    {
        return new ScriptsQuery(get_called_class());
    }

}
