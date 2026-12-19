<?php

declare(strict_types=1);

namespace backend\tests\unit\controllers;

use backend\components\ServerCache;
use backend\controllers\CacheController;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Yii;
use yii\base\Component;
use yii\caching\ArrayCache;
use yii\caching\FileCache;
use yii\caching\DummyCache;
use yii\helpers\FileHelper;
use yii\web\Application;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\IdentityInterface;
use yii\web\MethodNotAllowedHttpException;

final class CacheControllerTest extends TestCase
{
    private $previousApp;
    private array $previousAliases;
    private array $previousServer;
    private string $directory;
    private CacheController $controller;
    private FileCache $frontendQueries;
    private FileCache $frontendFragments;

    protected function setUp(): void
    {
        $this->previousApp = Yii::$app;
        $this->previousAliases = Yii::$aliases;
        $this->previousServer = $_SERVER;
        $this->directory = Yii::getAlias('@backend/runtime/server-cache-tests/') . uniqid('', true);
        FileHelper::createDirectory($this->directory . '/frontend/runtime');
        file_put_contents($this->directory . '/frontend/runtime/app_config.php', '<?php // preserved settings');
        Yii::setAlias('@frontend', $this->directory . '/frontend');
        $cacheConfig = require dirname(__DIR__, 4) . '/common/config/frontend-cache.php';
        Yii::$app = null;

        new Application([
            'id' => 'cache-clear-test',
            'basePath' => dirname(__DIR__, 3),
            'runtimePath' => $this->directory,
            'language' => 'ru-RU',
            'components' => [
                'request' => [
                    'cookieValidationKey' => 'cache-test',
                    'baseUrl' => '/admin', 'scriptUrl' => '/admin/index.php',
                    'scriptFile' => dirname(__DIR__, 3) . '/web/index.php',
                    'hostInfo' => 'https://example.test',
                ],
                'user' => ['identityClass' => 'backend\\models\\User', 'enableSession' => false, 'loginUrl' => null],
                'session' => new class extends Component {
                    public array $flashes = [];
                    public function setFlash($key, $value = true, $removeAfterAccess = true): void
                    {
                        $this->flashes[$key] = $value;
                    }
                },
                'cache' => ['class' => FileCache::class, 'cachePath' => $this->directory . '/backend-cache'],
                'frontendCache' => $cacheConfig['queryCache'],
                'frontendFragmentCache' => $cacheConfig['fragmentCache'],
                'serverCache' => ['class' => ServerCache::class],
                'i18n' => ['translations' => ['app' => [
                    'class' => 'yii\\i18n\\PhpMessageSource', 'basePath' => '@backend/messages',
                ]]],
            ],
        ]);
        $this->frontendQueries = Yii::createObject($cacheConfig['queryCache']);
        $this->frontendFragments = Yii::createObject($cacheConfig['fragmentCache']);
        Yii::$app->cache->set('query', 'backend');
        $this->frontendQueries->set('query', 'frontend');
        $this->frontendFragments->set('fragment', 'html');
        Yii::$app->user->setIdentity(new CacheTestIdentity());
        $this->controller = new CacheController('cache', Yii::$app);
        Yii::$app->controller = $this->controller;
        $_SERVER['REQUEST_METHOD'] = 'POST';
        Yii::$app->request->setBodyParams([
            Yii::$app->request->csrfParam => Yii::$app->request->getCsrfToken(),
            'returnUrl' => '/admin/management/settings/index',
        ]);
    }

    protected function tearDown(): void
    {
        Yii::$app = $this->previousApp;
        Yii::$aliases = $this->previousAliases;
        $_SERVER = $this->previousServer;
        FileHelper::removeDirectory($this->directory);
    }

    public function testPostClearsBothFrontendStoresAndBackendCache(): void
    {
        $response = $this->controller->runAction('flush');
        self::assertSame(302, $response->statusCode);
        self::assertSame('https://example.test/admin/management/settings/index', $response->headers->get('Location'));
        self::assertFalse(Yii::$app->cache->get('query'));
        self::assertFalse($this->frontendQueries->get('query'));
        self::assertFalse($this->frontendFragments->get('fragment'));
        self::assertArrayHasKey('success', Yii::$app->session->flashes);
        self::assertFileExists($this->directory . '/frontend/runtime/app_config.php');
    }

    public function testGetCannotClearCache(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        try {
            $this->controller->runAction('flush');
            self::fail('GET must be rejected.');
        } catch (MethodNotAllowedHttpException $exception) {
            self::assertSame(405, $exception->statusCode);
        }
        $this->assertCachesRemain();
    }

    public function testGuestCannotClearCache(): void
    {
        Yii::$app->user->setIdentity(null);
        try {
            $this->controller->runAction('flush');
            self::fail('Guests must be rejected.');
        } catch (ForbiddenHttpException $exception) {
            self::assertSame(403, $exception->statusCode);
        }
        $this->assertCachesRemain();
    }

    public function testCsrfIsRequired(): void
    {
        Yii::$app->request->setBodyParams([]);
        try {
            $this->controller->runAction('flush');
            self::fail('POST without CSRF must be rejected.');
        } catch (BadRequestHttpException $exception) {
            self::assertSame(400, $exception->statusCode);
        }
        $this->assertCachesRemain();
    }

    public function testFailureDoesNotSkipOtherCachesOrReportSuccess(): void
    {
        Yii::$app->set('cache', new class extends ArrayCache {
            public function flush()
            {
                throw new RuntimeException('Cache unavailable');
            }
        });
        $this->controller->runAction('flush');
        self::assertFalse($this->frontendQueries->get('query'));
        self::assertFalse($this->frontendFragments->get('fragment'));
        self::assertArrayHasKey('error', Yii::$app->session->flashes);
        self::assertArrayNotHasKey('success', Yii::$app->session->flashes);
    }

    public function testFrontendFilesAreClearedWhenBackendCacheIsDisabled(): void
    {
        Yii::$app->set('cache', new DummyCache());
        $this->controller->runAction('flush');
        self::assertFalse($this->frontendQueries->get('query'));
        self::assertFalse($this->frontendFragments->get('fragment'));
        self::assertArrayHasKey('success', Yii::$app->session->flashes);
    }

    public function testNavbarUsesPostFormWithCsrfAndHidesButtonForGuests(): void
    {
        $this->controller->action = $this->controller->createAction('flush');
        $template = Yii::getAlias('@backend/views/layouts/navbar.php');
        $html = Yii::$app->view->renderFile($template);
        $document = new \DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">' . $html);
        $xpath = new \DOMXPath($document);
        $forms = $xpath->query('//form[contains(@action, "cache%2Fflush")]');
        self::assertSame(1, $forms->length);
        self::assertSame('post', $forms->item(0)->getAttribute('method'));
        self::assertSame(1, $xpath->query('.//input[@name="_csrf"]', $forms->item(0))->length);
        self::assertSame(1, $xpath->query('.//input[@name="returnUrl"]', $forms->item(0))->length);
        self::assertStringContainsString('Очистить серверный кэш', $html);
        Yii::$app->user->setIdentity(null);
        self::assertStringNotContainsString('cache%2Fflush', Yii::$app->view->renderFile($template));
    }

    /** @dataProvider invalidReturnUrls */
    public function testReturnUrlStaysInBackend($url): void
    {
        $body = Yii::$app->request->bodyParams;
        $body['returnUrl'] = $url;
        Yii::$app->request->setBodyParams($body);
        $response = $this->controller->runAction('flush');
        self::assertSame('https://example.test/admin/index.php?r=site%2Findex', $response->headers->get('Location'));
    }

    public static function invalidReturnUrls(): array
    {
        return [
            ['https://outside.test/'], ['//outside.test/'], ['/\\outside.test/'],
            ['/admin/\\outside.test/'], ["/admin/\r\nX-Test: true"], [['/admin/site/index']],
        ];
    }

    private function assertCachesRemain(): void
    {
        self::assertSame('backend', Yii::$app->cache->get('query'));
        self::assertSame('frontend', $this->frontendQueries->get('query'));
        self::assertSame('html', $this->frontendFragments->get('fragment'));
    }
}

final class CacheTestIdentity implements IdentityInterface
{
    public static function findIdentity($id) { return null; }
    public static function findIdentityByAccessToken($token, $type = null) { return null; }
    public function getId() { return 1; }
    public function getAuthKey() { return ''; }
    public function validateAuthKey($authKey) { return false; }
}
