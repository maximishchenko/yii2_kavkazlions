<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\DTO;

use frontend\modules\seo\components\SeoProperties\Interfaces\SeoPropertiesDTOInterface;

abstract class SeoPropertiesDTO implements SeoPropertiesDTOInterface
{
    /**
     * @see SeoPropertiesDTOInterface::getPropertiesArray()
     */
    public function getPropertiesArray(): array
    {
        return array_filter($this->mapPropertiesToArray(), static fn($v) => $v !== null);
    }
}
