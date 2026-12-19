<?php

declare(strict_types=1);

namespace frontend\widgets;

use backend\modules\content\models\Materials;
use frontend\components\FragmentCache;
use frontend\components\ImageHtml;
use yii\base\Widget;
use yii\helpers\HtmlPurifier;

final class MaterialsBlock extends Widget
{
    /**
     * Slug ЧПУ
     *
     * @var string | null $slug
     */
    public $slug;

    /**
     * Уникальный ID материала
     *
     * @var int | null $id
     */
    public $id;

    public function run(): string
    {
        $cond = $this->slug !== null
            ? ['slug' => $this->slug]
            : ['id' => $this->id];

        return FragmentCache::remember('materials', __FILE__, function () use ($cond): string {
            return $this->renderMaterial($cond);
        }, $cond, [Materials::class]);
    }

    private function renderMaterial(array $cond): string
    {
        $material = Materials::findOne($cond);
        if (!$material) {
            return '';
        }

        return ImageHtml::optimizeImages(HtmlPurifier::process($material->text, function ($config) {
            $definition = $config->getHTMLDefinition(true);
            $definition->addAttribute('a', 'data-fancybox', 'Text');
            $definition->addAttribute('a', 'data-caption', 'Text');
        }), $material);
    }
}
