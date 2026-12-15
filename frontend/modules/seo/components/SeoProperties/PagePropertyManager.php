<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties;

use frontend\modules\seo\components\SeoProperties\DTO\MetaPropertiesDTO;
use frontend\modules\seo\components\SeoProperties\DTO\OpenGraphPropertiesDTO;
use frontend\modules\seo\models\MetaTags;
use frontend\modules\seo\components\SeoProperties\Enums\MetaProperties;
use yii\helpers\Url;
use yii\web\View;

final class PagePropertyManager
{

    public static string $h1Title = 'h1Title';

    public static string $descriptionSnippet = 'descriptionSnippet';

    private View $view;

    public function __construct(View $view)
    {
        $this->view = $view;
    }

    public function register(): self
    {
        /**
         * Получение списка свойств для текущей страницы
         */
        if (($properties = MetaTags::getPropertiesByCurrentUrl()) !== null) {

            /**
             * Зарегистрировать meta свойства
             */
            $this->handleMetaProperties($properties);

            /**
             * Зарегистрировать og свойства
             */
            $this->handleOpenGraphProperties($properties);
        }
        $this->handleUrlCanonical();
        return $this;
    }

    /**
     * @param MetaTags $properties
     * @return void
     */
    private function handleMetaProperties(MetaTags $properties): void
    {
        $metaProperties = new MetaPropertiesDTO(
            $meta_title = $properties->meta_title,
            $meta_description = $properties->meta_description,
            $meta_keywords = $properties->meta_keywords
        );

        foreach ($metaProperties->getPropertiesArray() as $name => $value) {
            $this->registerMetaProperty($name, $value, false);
        }
    }

    /**
     * @param MetaTags $properties
     * @return void
     */
    private function handleOpenGraphProperties(MetaTags $properties): void
    {
        $ogProperties = new OpenGraphPropertiesDTO(
            $ogTitle = $properties->og_title,
            $ogDescription = $properties->og_description,
            $ogImage = $properties->og_image,
            $ogSiteName = $properties->og_sitename,
            $ogType = $properties->og_type,
            $ogUrl = $properties->og_url,
        );

        foreach ($ogProperties->getPropertiesArray() as $name => $value) {
            $this->registerMetaProperty($name, $value, true);
        }
    }

    /**
     * @return void
     */
    private function handleUrlCanonical(): void
    {
        $this->view->registerLinkTag(['rel' => 'canonical', 'href' => Url::canonical()]);
    }

    /**
     * @param string $name
     * @param string $value
     * @param bool $isProperty
     * @return void
     */
    private function registerMetaProperty(string $name, string $value, bool $isProperty): void
    {
        /**
         * Установить title
         */
        if ($name == MetaProperties::TITLE->value) {
            $this->view->title = $value;
        } else {
            /**
             * Установить мета-тэг или свойство
             */
            if ($isProperty) {
                $options = [
                  'property' => $name,
                  'content' => $value,
                ];
            } else {
                $options = [
                    'name' => $name,
                    'content' => $value,
                ];
            }
            $this->view->registerMetaTag($options);
        }
    }
}