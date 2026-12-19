<?php

declare(strict_types=1);

namespace frontend\tests\unit\components;

use frontend\components\FragmentCache;
use frontend\assets\FancyboxAsset;
use frontend\assets\SwiperAsset;
use frontend\models\ChroniclesMedia;
use frontend\models\Materials;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\base\Component;
use yii\caching\Dependency;
use yii\caching\FileCache;
use yii\helpers\FileHelper;
use yii\web\Application;
use yii\web\View;

final class FragmentCacheTest extends TestCase
{
    private $previousApp;
    private array $previousAliases;
    private array $previousServer;
    private string $directory;

    protected function setUp(): void
    {
        $this->previousApp = Yii::$app;
        $this->previousAliases = Yii::$aliases;
        $this->previousServer = $_SERVER;
        Yii::$app = null;
        $this->directory = Yii::getAlias('@frontend/runtime/fragment-cache-tests/') . uniqid('', true);
        FileHelper::createDirectory($this->directory . '/source');
        file_put_contents($this->directory . '/source/template.php', '<?php // test');
        $params = require Yii::getAlias('@frontend/config/params.php');
        $params['fragmentCache']['enabled'] = true;

        new Application([
            'id' => 'fragment-cache-test',
            'basePath' => Yii::getAlias('@frontend'),
            'runtimePath' => $this->directory,
            'language' => 'ru-RU',
            'params' => $params,
            'components' => [
                'request' => [
                    'cookieValidationKey' => 'test', 'scriptUrl' => '/index.php',
                    'scriptFile' => Yii::getAlias('@frontend/web/index.php'),
                    'baseUrl' => '', 'hostInfo' => 'https://example.test',
                ],
                'user' => ['identityClass' => 'frontend\\models\\User', 'enableSession' => false],
                'db' => ['class' => 'yii\\db\\Connection', 'dsn' => 'sqlite::memory:'],
                'cache' => ['class' => FileCache::class, 'cachePath' => $this->directory . '/queries'],
                'fragmentCache' => ['class' => FileCache::class, 'cachePath' => $this->directory . '/fragments'],
                'configManager' => new class extends Component {
                    public function getItemValue($name)
                    {
                        if ($name === 'mapApiKey') {
                            return 'test-map-key';
                        }
                        return preg_match('/id$/i', $name) ? 1 : null;
                    }
                },
                'i18n' => ['translations' => ['app' => [
                    'class' => 'yii\\i18n\\PhpMessageSource', 'basePath' => '@frontend/messages',
                ]]],
                'assetManager' => [
                    'basePath' => $this->directory,
                    'bundles' => [
                        SwiperAsset::class => ['sourcePath' => null, 'baseUrl' => '/assets', 'js' => ['swiper.js'], 'css' => []],
                        FancyboxAsset::class => ['sourcePath' => null, 'baseUrl' => '/assets', 'js' => ['fancybox.js'], 'css' => []],
                    ],
                ],
            ],
        ]);
        $_SERVER['REQUEST_METHOD'] = 'GET';
        Yii::$app->request->setPathInfo('probe');
        $this->createContent();
    }

    protected function tearDown(): void
    {
        Yii::$app->db->close();
        Yii::$app = $this->previousApp;
        Dependency::resetReusableData();
        FileHelper::removeDirectory($this->directory);
        Yii::$aliases = $this->previousAliases;
        $_SERVER = $this->previousServer;
    }

    /** @dataProvider pages */
    public function testColdAndWarmPage(string $route, array $parameters): void
    {
        [$cold, $coldView] = $this->renderPage($route, $parameters);
        [$warm, $warmView] = $this->renderPage($route, $parameters);
        self::assertNotSame('', trim($cold));
        self::assertSame(preg_replace('/>\s+</', '><', $cold), preg_replace('/>\s+</', '><', $warm));
        self::assertSame($coldView->title, $warmView->title);
        self::assertSame($coldView->params, $warmView->params);
        self::assertSame(array_keys($coldView->assetBundles), array_keys($warmView->assetBundles));
        self::assertSame($coldView->js, $warmView->js);
    }

    public static function pages(): array
    {
        $pages = [];
        foreach (['site/index', 'history/index', 'contacts/index', 'management/index', 'documents/index',
            'chronicles/index', 'sponsors/index', 'sponsors/proposal', 'sponsors/partners-services', 'calendar/index'] as $route) {
            $pages[$route] = [$route, []];
        }
        foreach (['management/view', 'documents/category', 'documents/view', 'chronicles/view',
            'sponsors/partners-services-view', 'calendar/view'] as $route) {
            $pages[$route] = [$route, ['slug' => 'sample']];
        }
        $pages['management/leader'] = ['management/leader', ['companySlug' => 'sample', 'slug' => 'sample']];
        $pages['chronicles/year'] = ['chronicles/year', ['slug' => 'sample', 'year' => 2026]];
        $pages['chronicles/detail'] = ['chronicles/detail', ['slug' => 'sample', 'chronicleSlug' => 'sample']];
        return $pages;
    }

    public function testLibraryImagesUseTheirOwnNameAndVersionInEditorMarkup(): void
    {
        Yii::$app->db->createCommand()->update('materials_images', [
            'image' => 'library.webp', 'name' => 'Фото школы', 'updated_at' => 42,
        ], ['id' => 1])->execute();
        $owner = (object) ['name' => 'Материал', 'updated_at' => 10];
        $html = \frontend\components\ImageHtml::optimizeImages(
            '<img src="/uploads/materials-images/library.webp" alt="Old">', $owner
        );
        self::assertStringContainsString('alt="Фото школы"', $html);
        self::assertStringContainsString('library.webp?v=42', $html);
        $absolute = \frontend\components\ImageHtml::optimizeImages(
            '<img src="https://example.test/uploads/materials-images/library.webp">', $owner
        );
        self::assertStringContainsString('library.webp?v=42', $absolute);
        self::assertStringContainsString('alt="Фото школы"', $absolute);
    }

    public function testArchiveGalleryPreservesChronicleNameAndVersion(): void
    {
        Yii::$app->db->createCommand()->update('chronicles', [
            'image' => 'event.webp', 'name' => 'Событие', 'updated_at' => 42,
        ], ['id' => 1])->execute();
        $archives = \frontend\models\Chronicles::getArchiveImagesByYear(1);
        $images = array_values($archives)[0];
        self::assertSame('Событие', $images[0]['alt']);
        self::assertSame('/uploads/chronicles/event.webp?v=42', $images[0]['url']);
    }

    public function testChronicleAttachmentsUseRelatedChronicleVersion(): void
    {
        Yii::$app->db->createCommand()->update('chronicles', ['updated_at' => 42], ['id' => 1])->execute();
        Yii::$app->db->createCommand()->update('chronicles_media', [
            'chronicle_id' => 1, 'media' => 'photo.webp', 'media_type' => ChroniclesMedia::MEDIA_TYPE_IMAGE,
        ], ['id' => 1])->execute();

        $chronicle = \frontend\models\Chronicles::findOne(1);
        $media = $chronicle->chroniclesMedia[0];
        self::assertSame($chronicle, $media->chronicles);
        self::assertSame('/uploads/chronicles-media/photo.webp?v=42', $media->getMediaUrl());

        $chronicle->updated_at = 43;
        $media->media = 'video.mp4';
        $media->media_type = ChroniclesMedia::MEDIA_TYPE_VIDEO;
        self::assertSame('/uploads/chronicles-media/video.mp4?v=43', $media->getMediaUrl());

        $standalone = ChroniclesMedia::findOne(1);
        self::assertSame('/uploads/chronicles-media/photo.webp?v=42', $standalone->getMediaUrl());
    }

    public function testVersionsAndDataInvalidateWithoutChangingQueryCache(): void
    {
        Yii::$app->cache->set('query-sentinel', 'keep');
        $calls = 0;
        $producer = static function () use (&$calls): string { return (string) ++$calls; };
        $source = $this->directory . '/source/template.php';
        $remember = static fn (): string => FragmentCache::remember('probe', $source, $producer, [], [Materials::class]);
        self::assertSame('1', $remember());
        Dependency::resetReusableData();
        self::assertSame('1', $remember());
        Yii::$app->db->createCommand()->update('materials', ['updated_at' => 2], ['id' => 1])->execute();
        Dependency::resetReusableData();
        self::assertSame('2', $remember());
        $params = Yii::$app->params;
        $params['fragmentCache']['fragments']['probe']['version'] = '2';
        Yii::$app->params = $params;
        self::assertSame('3', $remember());
        $params['fragmentCache']['version'] = '2';
        Yii::$app->params = $params;
        self::assertSame('4', $remember());
        self::assertSame('keep', Yii::$app->cache->get('query-sentinel'));
        self::assertTrue(Yii::$app->db->enableQueryCache);
    }

    public function testMediaEditsAndNestedTemplateChangesInvalidate(): void
    {
        $calls = 0;
        $producer = static function () use (&$calls): string { return (string) ++$calls; };
        $source = $this->directory . '/source/template.php';
        $remember = static fn (): string => FragmentCache::remember('probe', $source, $producer, [], [ChroniclesMedia::class]);
        self::assertSame('1', $remember());
        Yii::$app->db->createCommand()->update('chronicles_media', ['media' => 'new.jpg'], ['id' => 1])->execute();
        Dependency::resetReusableData();
        self::assertSame('2', $remember());
        file_put_contents($this->directory . '/source/nested.php', '<?php // newly added partial');
        Dependency::resetReusableData();
        self::assertSame('3', $remember());
        file_put_contents($this->directory . '/source/nested.php', '<?php // edited partial');
        Dependency::resetReusableData();
        self::assertSame('4', $remember());
    }

    public function testPageKeysAndBypass(): void
    {
        $this->renderPage('history/index', []);
        $source = Yii::getAlias('@frontend/themes/v1/views/history/index.php');
        Yii::$app->request->setQueryParams(['page' => 1, 'sort' => 'name']);
        $first = FragmentCache::pageOptions($source);
        Yii::$app->request->setQueryParams(['sort' => 'name', 'page' => 1]);
        self::assertSame($first['variations'], FragmentCache::pageOptions($source)['variations']);
        Yii::$app->request->setQueryParams(['page' => 2, 'sort' => 'name']);
        self::assertNotSame($first['variations'], FragmentCache::pageOptions($source)['variations']);
        $_SERVER['REQUEST_METHOD'] = 'POST';
        self::assertFalse(FragmentCache::pageOptions($source)['enabled']);
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $identity = new \frontend\models\User();
        $identity->id = 1;
        Yii::$app->user->setIdentity($identity);
        self::assertFalse(FragmentCache::pageOptions($source)['enabled']);
    }

    public function testWarmListDoesNotLoadContent(): void
    {
        $this->renderPage('history/index', []);
        $html = Yii::$app->view->render('index', ['loadFragmentData' => static function (): array {
            self::fail('A cache hit must not load fragment data.');
        }], Yii::$app->controller);
        self::assertStringContainsString('history-list', $html);
    }

    public function testMaterialSelectorsAndUpdates(): void
    {
        Yii::$app->db->createCommand()->update('materials', ['text' => '<strong>First</strong>'], ['id' => 1])->execute();
        Yii::$app->db->createCommand()->insert('materials', [
            'id' => 2, 'slug' => 'other', 'text' => '<strong>Second</strong>',
        ])->execute();
        $widget = 'frontend\\widgets\\MaterialsBlock';
        self::assertSame('<strong>First</strong>', $widget::widget(['id' => 1]));
        self::assertSame('<strong>Second</strong>', $widget::widget(['slug' => 'other']));
        Yii::$app->db->createCommand()->update('materials', [
            'text' => '<strong>Updated</strong>', 'updated_at' => 2,
        ], ['id' => 1])->execute();
        Dependency::resetReusableData();
        self::assertSame('<strong>Updated</strong>', $widget::widget(['id' => 1]));
        Yii::$app->db->createCommand()->delete('materials', ['id' => 1])->execute();
        Dependency::resetReusableData();
        self::assertSame('', $widget::widget(['id' => 1]));
    }

    public function testDisabledCacheAndConfiguredLifetime(): void
    {
        $params = Yii::$app->params;
        $params['fragmentCache']['enabled'] = false;
        Yii::$app->params = $params;
        $calls = 0;
        $producer = static function () use (&$calls): string { return (string) ++$calls; };
        $source = $this->directory . '/source/template.php';
        self::assertSame('1', FragmentCache::remember('probe', $source, $producer));
        self::assertSame('2', FragmentCache::remember('probe', $source, $producer));
        $params['fragmentCache']['enabled'] = true;
        $params['fragmentCache']['duration'] = 600;
        $params['fragmentCache']['fragments']['probe'] = ['duration' => 30, 'version' => '2'];
        Yii::$app->params = $params;
        self::assertSame(30, FragmentCache::options('probe', $source)['duration']);
        self::assertSame(600, FragmentCache::options('another', $source)['duration']);
        self::assertSame('3', FragmentCache::remember('probe', $source, $producer));
        self::assertSame('3', FragmentCache::remember('probe', $source, $producer));
        Yii::$app->language = 'en';
        self::assertSame('4', FragmentCache::remember('probe', $source, $producer));
    }

    public function testFlushesAreIsolated(): void
    {
        $calls = 0;
        $producer = static function () use (&$calls): string { return (string) ++$calls; };
        $source = $this->directory . '/source/template.php';
        Yii::$app->cache->set('query-sentinel', 'keep');
        self::assertSame('1', FragmentCache::remember('probe', $source, $producer));
        Yii::$app->fragmentCache->flush();
        self::assertSame('keep', Yii::$app->cache->get('query-sentinel'));
        self::assertSame('2', FragmentCache::remember('probe', $source, $producer));
        Yii::$app->cache->flush();
        Dependency::resetReusableData();
        self::assertSame('2', FragmentCache::remember('probe', $source, $producer));
    }

    private function renderPage(string $route, array $parameters): array
    {
        Dependency::resetReusableData();
        $view = new View(['theme' => [
            'basePath' => '@frontend/themes/v1',
            'pathMap' => ['@frontend/views' => '@frontend/themes/v1/views'],
        ]]);
        Yii::$app->set('view', $view);
        [$id, $action] = explode('/', $route);
        $class = 'frontend\\controllers\\' . ucfirst($id) . 'Controller';
        $controller = new $class($id, Yii::$app, ['layout' => false]);
        Yii::$app->controller = $controller;
        $controller->action = $controller->createAction($action);
        Yii::$app->request->setPathInfo($route);
        Yii::$app->request->setQueryParams($parameters);
        return [$controller->action->runWithParams($parameters), $view];
    }

    private function createContent(): void
    {
        $columns = [
            'id' => 'INTEGER PRIMARY KEY', 'name' => "TEXT DEFAULT 'Sample'", 'slug' => "TEXT DEFAULT 'sample'",
            'sort' => 'INTEGER DEFAULT 1', 'status' => 'INTEGER DEFAULT 1', 'updated_at' => 'INTEGER DEFAULT 1',
            'created_at' => 'INTEGER', 'created_by' => 'INTEGER', 'updated_by' => 'INTEGER',
            'parent_id' => 'INTEGER DEFAULT 0', 'category_id' => 'INTEGER DEFAULT 1',
            'management_company_id' => 'INTEGER DEFAULT 1', 'document_id' => 'INTEGER DEFAULT 1',
            'partner_services_id' => 'INTEGER DEFAULT 1', 'chronicle_id' => 'INTEGER DEFAULT 1',
            'date_start' => 'INTEGER DEFAULT 1799000000', 'date_end' => 'INTEGER DEFAULT 1799100000',
            'published_at' => 'INTEGER DEFAULT 1790000000', 'age_from' => 'INTEGER DEFAULT 0',
            'age_to' => 'INTEGER DEFAULT 0', 'latitude' => 'REAL DEFAULT 43', 'longitude' => 'REAL DEFAULT 44',
        ];
        foreach (['description', 'image', 'title', 'text', 'comment', 'media', 'media_type', 'location', 'level',
            'address', 'phone', 'email', 'parallax_image', 'parallax_text', 'backgroundImage', 'attach', 'url', 'url_target'] as $name) {
            $columns[$name] = "TEXT DEFAULT ''";
        }
        foreach (['Advantages', 'Chronicles', 'ChroniclesCategory', 'ChroniclesMedia', 'Contacts', 'Documents',
            'DocumentsCategory', 'DocumentsAttach', 'Events', 'History', 'ManagementCompany', 'ManagementLeader',
            'Materials', 'MaterialsImages', 'Partners', 'PartnerServices', 'PartnerServicesImages', 'Slider', 'User'] as $name) {
            $class = 'frontend\\models\\' . $name;
            $tableColumns = $columns;
            if ($name === 'ChroniclesMedia') {
                unset($tableColumns['updated_at']);
            }
            Yii::$app->db->createCommand()->createTable($class::tableName(), $tableColumns)->execute();
            Yii::$app->db->createCommand()->insert($class::tableName(), ['id' => 1])->execute();
        }
        $pdo = Yii::$app->db->getMasterPdo();
        $pdo->sqliteCreateFunction('FROM_UNIXTIME', static fn ($value) => gmdate('Y-m-d H:i:s', (int) $value));
        $pdo->sqliteCreateFunction('YEAR', static fn ($value) => (int) substr((string) $value, 0, 4));
    }
}
