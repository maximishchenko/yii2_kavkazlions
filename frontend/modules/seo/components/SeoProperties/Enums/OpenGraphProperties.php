<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\Enums;

/**
 * Перечень свойств OpenGraph
 */
enum OpenGraphProperties: string {


    /**
     * og:title tag name
     */
    case OG_TITLE = 'og:title';

    /**
     * og:description tag name
     */
    case OG_DESCRIPTION = 'og:description';

    /**
     * og:type tag name
     */
    case OG_TYPE = 'og:type';

    /**
     * og:sitename tag name
     */
    case OG_SITENAME = 'og:sitename';

    /**
     * og:image tag name
     */
    case OG_IMAGE = 'og:image';

    /**
     * og:url tag name
     */
    case OG_URL = 'og:url';
}
