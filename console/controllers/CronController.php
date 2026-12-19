<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii2tech\crontab\CronTab;
use yii\console\ExitCode;

class CronController extends Controller
{
    /**
     * Applies cron jobs from this controller to the system crontab.
     */
    public function actionIndex(): int
    {
        $cronTab = new CronTab();
        $cronTab->setJobs([
            [
                'line' => '0 22 * * * cd ' . Yii::getAlias('@app') . '/.. && php yii events/geocode',
            ],
            // [
            //     'line' => '0 23 * * * cd ' . Yii::getAlias('@app') . '/.. && php8.3 yii video/convert',
            // ],
        ]);
        $cronTab->apply();

        $this->stdout("Crontab applied.\n");

        return ExitCode::OK;
    }
}
