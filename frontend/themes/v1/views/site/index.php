<?php

/** @var yii\web\View $this */

use frontend\components\FragmentCache;
use frontend\assets\SwiperAsset;
use frontend\models\Advantages;
use frontend\models\Chronicles;
use frontend\models\ChroniclesCategory;
use frontend\models\Contacts;
use frontend\models\Events;
use frontend\models\Slider;

$this->title = Yii::t('app', 'Main Page Title');

SwiperAsset::register($this);
$this->registerJs(<<<'JS'
document.querySelectorAll('.chronicles-main-slider').forEach(function (el) {
    new Swiper(el, {
        slidesPerView: 1.15,
        spaceBetween: 16,
        breakpoints: {
            640: { slidesPerView: 2.2 },
            1024: { slidesPerView: 3.3 },
            1280: { slidesPerView: 4.3 },
        },
        navigation: {
            addIcons: false,
            nextEl: el.querySelector('.swiper-button-next'),
            prevEl: el.querySelector('.swiper-button-prev'),
        },
    });
});
JS, \yii\web\View::POS_END);
?>
<?php if ($this->beginCache('home/slider', FragmentCache::options('home/slider', __FILE__, [], [Slider::class]))): ?>
    <?= $this->render('_slider', ['sliders' => Slider::find()->active()->orderBy(['sort' => SORT_ASC])->all()]) ?>
    <?php $this->endCache(); ?>
<?php endif; ?>

<div class="site-index">
    <?php if ($this->beginCache('home/events', FragmentCache::options('home/events', __FILE__, [], [Events::class]))): ?>
        <?php $events = Events::find()->orderBy(['date_start' => SORT_DESC])->all(); ?>
        <?= $this->render('@frontend/views/calendar/_announces', ['models' => $events, 'animate' => true, 'calendarLink' => true]) ?>
        <?= $this->render('@frontend/views/calendar/_map', ['models' => $events]) ?>
        <?php $this->endCache(); ?>
    <?php endif; ?>

    <?php if ($this->beginCache('home/advantages', FragmentCache::options('home/advantages', __FILE__, [], [Advantages::class]))): ?>
        <?= $this->render('_advantages', ['advantages' => Advantages::find()->orderBy(['sort' => SORT_ASC])->all()]) ?>
        <?php $this->endCache(); ?>
    <?php endif; ?>

    <?php if ($this->beginCache('home/chronicles', FragmentCache::options('home/chronicles', __FILE__, [], [ChroniclesCategory::class, Chronicles::class]))): ?>
        <?php
        $categories = ChroniclesCategory::find()->orderBy(['sort' => SORT_ASC])->with([
            'chronicles' => static function (\frontend\models\query\ChroniclesQuery $query) {
                $query->andWhere(['not', ['published_at' => null]])->orderBy(['published_at' => SORT_DESC]);
            },
        ])->all();
        $categories = array_values(array_filter($categories, static fn ($category) => !empty($category->chronicles)));
        ?>
        <?= $this->render('_chronicles', ['categories' => $categories]) ?>
        <?php $this->endCache(); ?>
    <?php endif; ?>

    <?php if ($this->beginCache('home/contacts', FragmentCache::options('home/contacts', __FILE__, [], [Contacts::class]))): ?>
        <?= $this->render('@frontend/views/contacts/_map', ['contacts' => Contacts::find()->all(), 'showTitle' => true]) ?>
        <?php $this->endCache(); ?>
    <?php endif; ?>
</div>
