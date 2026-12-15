<?php

declare(strict_types=1);

namespace backend\modules\seo\models;

use backend\modules\seo\models\query\RedirectsQuery;
use common\models\Sort;
use common\models\Status;
use common\modules\seo\models\RedirectCodes;
use common\modules\seo\models\Redirects as CommonRedirects;
use Yii;
use yii\helpers\ArrayHelper;

class Redirects extends CommonRedirects
{
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            ['redirect_code', 'in', 'range' => array_keys(RedirectCodes::getRedirectCodesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            [['source_url', 'destination_url'], 'url'],
            [['source_url', 'destination_url'], 'validateDomain'],
            ['destination_url', 'validateDestinationPath'],
            ['source_url', 'unique', 'targetAttribute' => ['sourceUrlPath' => 'source_url']],
        ]);
    }

    public function validateDomain(string $attribute): void
    {
        $host = parse_url(Yii::$app->urlManager->hostInfo, PHP_URL_HOST);
        $urlHost = parse_url($this->$attribute, PHP_URL_HOST);
        if (!is_string($host) || !is_string($urlHost) || strcasecmp($urlHost, $host) !== 0) {
            $this->addError($attribute, Yii::t('app', 'Redirects Invalid Domain', ['host' => $host]));
        }
    }

    public function validateDestinationPath(string $attribute): void
    {
        if (!$this->hasErrors('source_url') && $this->getDestinationUrlPath() === $this->getSourceUrlPath()) {
            $this->addError($attribute, Yii::t('app', 'Redirects Same Path'));
        }
    }

    private function getDestinationUrlPath(): string
    {
        return parse_url($this->destination_url, PHP_URL_PATH) ?? '/';
    }

    public function getSourceUrlPath(): string
    {
        return parse_url($this->source_url, PHP_URL_PATH) ?? '/';
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->source_url = $this->getSourceUrlPath();
        $this->destination_url = $this->getDestinationUrlPath();
        return true;
    }

    public function afterFind(): void
    {
        parent::afterFind();

        $hostInfo = rtrim(Yii::$app->urlManager->hostInfo, '/');
        foreach (['source_url', 'destination_url'] as $attribute) {
            $this->$attribute = $hostInfo . $this->$attribute;
        }
    }

    public function attributeLabels(): array
    {   
        return ArrayHelper::merge(parent::attributeLabels(), [
            'source_url' => Yii::t('app', 'Redirects Source Url'),
            'destination_url' => Yii::t('app', 'Redirects Destination Url'),
            'redirect_code' => Yii::t('app', 'Redirects Redirect Code'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'source_url' => Yii::t('app', 'Redirects Source Url Hint', ['hostInfo' => Yii::$app->urlManager->hostInfo]),
            'destination_url' => Yii::t('app', 'Redirects Destination Url Hint', ['hostInfo' => Yii::$app->urlManager->hostInfo]),
            'redirect_code' => Yii::t('app', 'Redirects Redirect Code Hint'),
        ]);
    }

    public static function find(): RedirectsQuery
    {
        return new RedirectsQuery(get_called_class());
    }

}
