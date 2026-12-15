<?php

declare(strict_types=1);

namespace backend\modules\seo\models;

use backend\modules\seo\models\query\MetaTagsQuery;
use common\models\Sort;
use common\models\Status;
use common\modules\seo\models\MetaTags as CommonMetaTags;
use common\modules\seo\models\OgTypes;
use Yii;
use yii\helpers\ArrayHelper;

class MetaTags extends CommonMetaTags
{

    public function rules(): array
    {
        // Check uniqueness against the stored path after validating the full URL.
        $rules = array_filter(parent::rules(), static fn(array $rule): bool =>
            $rule[1] !== 'unique' || $rule[0] !== ['url']
        );

        return ArrayHelper::merge($rules, [
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            ['url', 'required'],
            ['url', 'url'],
            ['url', 'validateDomain'],
            ['url', 'unique', 'targetAttribute' => ['urlPath' => 'url']],
            [['og_url', 'og_image'], 'url', 'defaultScheme' => 'https'],
            ['og_sitename', 'default', 'value'=> Yii::$app->urlManager->hostInfo],
            [['og_type'], 'default', 'value'=> OgTypes::WEBSITE->value],
            [['og_type'], 'in', 'range' => array_keys(OgTypes::getOgTypesArray())],
        ]);
    }

    public function validateDomain(string $attribute): void
    {
        $host = parse_url(Yii::$app->urlManager->hostInfo, PHP_URL_HOST);
        $urlHost = parse_url($this->$attribute, PHP_URL_HOST);
        if (!is_string($host) || !is_string($urlHost) || strcasecmp($urlHost, $host) !== 0) {
            $this->addError($attribute, Yii::t('app', 'MetaTags Invalid Domain', ['host' => $host]));
        }
    }

    public function getUrlPath(): string
    {
        return parse_url($this->url, PHP_URL_PATH) ?? '/';
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->url = $this->getUrlPath();
        return true;
    }

    public function afterFind(): void
    {
        parent::afterFind();

        if ($this->url !== null) {
            $this->url = rtrim(Yii::$app->urlManager->hostInfo, '/') . $this->url;
        }
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'url' => Yii::t('app', 'MetaTags Url'),
            'meta_title' => Yii::t('app', 'Meta Title'),
            'meta_keywords' => Yii::t('app', 'Meta Keywords'),
            'meta_description' => Yii::t('app', 'Meta Description'),
            'og_title' => Yii::t('app', 'Og Title'),
            'og_description' => Yii::t('app', 'Og Description'),
            'og_image' => Yii::t('app', 'Og Image'),
            'og_url' => Yii::t('app', 'Og Url'),
            'og_sitename' => Yii::t('app', 'Og Sitename'),
            'og_type' => Yii::t('app', 'Og Type'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'url' => Yii::t('app', 'MetaTags Url Hint', ['hostInfo' => Yii::$app->urlManager->hostInfo]),
            'meta_title' => Yii::t('app', 'Meta Title Hint'),
            'meta_keywords' => Yii::t('app', 'Meta Keywords Hint'),
            'meta_description' => Yii::t('app', 'Meta Description Hint'),
            'og_title' => Yii::t('app', 'Og Title Hint'),
            'og_description' => Yii::t('app', 'Og Description Hint'),
            'og_image' => Yii::t('app', 'Og Image Hint'),
            'og_url' => Yii::t('app', 'Og Url Hint'),
            'og_sitename' => Yii::t('app', 'Og Sitename Hint'),
            'og_type' => Yii::t('app', 'Og Type Hint'),
        ]);
    }

    public static function find(): MetaTagsQuery
    {
        return new MetaTagsQuery(get_called_class());
    }

}
