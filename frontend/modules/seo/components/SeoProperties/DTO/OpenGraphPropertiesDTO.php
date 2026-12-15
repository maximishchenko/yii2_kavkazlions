<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\DTO;

use frontend\modules\seo\components\SeoProperties\Enums\OpenGraphProperties;
use frontend\modules\seo\components\SeoProperties\Interfaces\SeoPropertiesDTOInterface;

/**
 * Объект передачи данных для установки значений мета свойств OpenGraph
 */
final class OpenGraphPropertiesDTO extends SeoPropertiesDTO implements  SeoPropertiesDTOInterface
{
    /**
     * og:title tag name
     */
    public ?string $ogTitle = null;

    /**
     * og:description tag name
     */
    public ?string $ogDescription = null;

    /**
     * og:type tag name
     */
    public ?string $ogType = null;

    /**
     * og:sitename tag name
     */
    public ?string $ogSiteName = null;

    /**
     * og:image tag name
     */
    public ?string $ogImage = null;

    /**
     * og:url tag name
     */
    public ?string $ogUrl = null;

    public function __construct(string $ogTitle, $ogDescription, $ogType, $ogImage, $ogSiteName, $ogUrl)
    {
        $this->ogTitle = $ogTitle;
        $this->ogDescription = $ogDescription;
        $this->ogType = $ogType;
        $this->ogSiteName = $ogSiteName;
        $this->ogImage = $ogImage;
        $this->ogUrl = $ogUrl;
    }

    /**
     * @see SeoPropertiesDTOInterface::mapPropertiesToArray()
     */
    public function mapPropertiesToArray(): array
    {
        return [
            OpenGraphProperties::OG_TITLE->value => $this->ogTitle,
            OpenGraphProperties::OG_DESCRIPTION->value => $this->ogDescription,
            OpenGraphProperties::OG_TYPE->value => $this->ogType,
            OpenGraphProperties::OG_SITENAME->value => $this->ogSiteName,
            OpenGraphProperties::OG_IMAGE->value => $this->ogImage,
            OpenGraphProperties::OG_URL->value => $this->ogUrl,
        ];
    }
}
