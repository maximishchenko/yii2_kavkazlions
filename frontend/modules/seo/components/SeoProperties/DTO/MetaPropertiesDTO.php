<?php


declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\DTO;

use frontend\modules\seo\components\SeoProperties\Enums\MetaProperties;
use frontend\modules\seo\components\SeoProperties\Interfaces\SeoPropertiesDTOInterface;

/**
 * Объект передачи данных для установки значений мета свойств
 */
final class MetaPropertiesDTO extends SeoPropertiesDTO implements SeoPropertiesDTOInterface
{
    /**
     * Значение meta title
     * @var string|null
     */
    public ?string $meta_title = null;

    /**
     * Значение meta description
     * @var string|null
     */
    public ?string $meta_description = null;

    /**
     * Значение meta keywords
     * @var string|null
     */
    public ?string $meta_keywords = null;

    public function __construct(string $meta_title, string $meta_description, string $meta_keywords)
    {
        $this->meta_title = $meta_title;
        $this->meta_description = $meta_description;
        $this->meta_keywords = $meta_keywords;
    }

    /**
     * @see SeoPropertiesDTOInterface::mapPropertiesToArray()
     */
    public function mapPropertiesToArray(): array
    {
        return [
            MetaProperties::TITLE->value => $this->meta_title,
            MetaProperties::DESCRIPTION->value => $this->meta_description,
            MetaProperties::KEYWORDS->value => $this->meta_keywords,
        ];
    }
}
