<?php

declare(strict_types=1);

namespace backend\modules\management\models;

use Yii;

class Setting extends \yii\base\Model
{

    const TAB_SERVICES = 'services';
    const TAB_GLOBAL = 'global';
    const TAB_MATERIALS = 'materials';
    const TAB_IMAGES = 'images';

    public static function getTabsArray(): array
    {
        return [
            self::TAB_SERVICES => Yii::t('app', 'SETTING_SERVICES_TAB'),
            self::TAB_GLOBAL => Yii::t('app', 'SETTING_TAB_GLOBAL'),
            self::TAB_MATERIALS => Yii::t('app', 'TAB_MATERIALS'),
            self::TAB_IMAGES => Yii::t('app', 'TAB_IMAGES'),
        ];
    }

    public static function getGlobalTabsArray(): array
    {
        return [
            self::TAB_SERVICES,
            self::TAB_GLOBAL,
            self::TAB_MATERIALS,
            self::TAB_IMAGES,
        ];
    }

    public static function getTabsItems(): array
    {
        return [
            self::TAB_SERVICES => [
                'mapApiKey',
                'companyPositionLtd',
                'companyPositionLng',
            ],
            self::TAB_GLOBAL => [
                'companyName',
                'socialsVk',
                'socialsMax',
                'socialsOk',
                'is_website_offline',
                'startDate',
            ],
            self::TAB_MATERIALS => [
                'sponsorsProposalId',
                'contactsParallaxTitleID',
                'contactsParallaxSubTitleID',
                'contactsBottomParallaxTitleID',
                'contactsBottomParallaxSubTitleID',
                'templateFooterSloganID',
                'templateCompanyFullNameID',
                'sponsorsProposalBottomId',
                'historyTopParallaxTitleID',
                'historyBottomParallaxTitleID',
                'documentsTopParallaxTitleID',
                'documentsBottomParallaxTitleID',
                'managementTopParallaxTitleID',
                'managementBottomParallaxTitleID',
                'chroniclesTopParallaxTitleID',
                'chroniclesBottomParallaxTitleID',
                'partnersServicesTopParallaxTitleID',
                'partnersServicesBottomParallaxTitleID',
            ],
            self::TAB_IMAGES => [
                'contactsParallaxImageID',
                'sponsorsIndexParallaxImageID',
                'sponsorsProposalParallaxImageID',
                'partnersServicesParallaxImageID',
                'partnersServicesViewParallaxImageID',
                'historyParallaxImageID',
                'documentsTopParallaxImageID',
                'documentsBottomParallaxImageID',
                'managementTopParallaxImageID',
                'managementBottomParallaxImageID',
                'chroniclesTopParallaxImageID',
                'chroniclesBottomParallaxImageID',
            ],
        ];
    }
}
