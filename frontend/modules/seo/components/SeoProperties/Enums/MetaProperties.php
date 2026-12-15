<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\Enums;

/**
 * Перечень мета свойств
 */
enum MetaProperties: string
{

    /**
     * Название заголовка title
     */
    case TITLE = 'title';

    /**
     * Название заголовка description
     */
    case DESCRIPTION = 'description';

    /**
     * Название заголовка keywords
     */
    case KEYWORDS = 'keywords';
}
