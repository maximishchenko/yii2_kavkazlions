<?php

declare(strict_types=1);

namespace common\tests\unit\services;

use backend\modules\content\models\Events;
use common\services\EventGeocoder;
use common\services\GeoNamesClient;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\console\Application;
use yii\db\Connection;

final class EventGeocoderTest extends TestCase
{
    private const CITY = ['name' => 'Орёл', 'fcl' => 'P', 'lat' => '52.96879', 'lng' => '36.0791'];

    public function testCityMatching(): void
    {
        $client = new class extends GeoNamesClient {
            public array $places = [];

            protected function request(string $city): array
            {
                return ['geonames' => $this->places];
            }
        };
        $client->places = [self::CITY, ['name' => 'Другой город'] + self::CITY];
        self::assertSame(['latitude' => 52.96879, 'longitude' => 36.0791], $client->findCity(' г.  ОРЕЛ '));
        $client->places[] = self::CITY;
        self::assertNull($client->findCity('Орёл'));
        $client->places = [['lat' => 100] + self::CITY];
        self::assertNull($client->findCity('Орёл'));
        $client->places = [];
        self::assertNull($client->findCity('Орёл'));
    }

    public function testSaveAndBackfill(): void
    {
        $previousApp = Yii::$app;
        $container = Yii::$container;
        Yii::$container = new \yii\di\Container();
        Yii::$app = null;
        try {
            $app = new Application(['id' => 'geocode-test', 'basePath' => dirname(__DIR__, 3)]);
            $app->set('db', new Connection(['dsn' => 'sqlite::memory:']));
            $app->db->createCommand('CREATE TABLE events (
                id INTEGER PRIMARY KEY, name TEXT, slug TEXT, location TEXT, latitude REAL, longitude REAL,
                created_at INTEGER, updated_at INTEGER, created_by INTEGER, updated_by INTEGER
            )')->execute();
            $client = $this->createMock(GeoNamesClient::class);
            $client->expects(self::exactly(3))->method('findCity')->willReturnCallback(static function ($city) {
                return match ($city) {
                    'орел' => ['latitude' => 52.96879, 'longitude' => 36.0791],
                    'недоступно' => throw new \RuntimeException('timeout'),
                    'неизвестно' => null,
                };
            });
            Yii::$container->setSingleton(GeoNamesClient::class, $client);
            $event = new Events(['location' => 'г. Орёл', 'name' => 'Первенство']);
            self::assertTrue($event->save(false));
            self::assertSame(52.96879, (float) $event->latitude);
            $event->name = 'Кубок';
            $event->location = 'Орел ';
            self::assertTrue($event->save(false));
            $other = new Events(['location' => 'город Орёл', 'name' => 'Чемпионат']);
            self::assertTrue($other->save(false));
            self::assertSame(36.0791, (float) Events::find()->select('longitude')->where(['id' => $other->id])->scalar());

            $event->location = 'недоступно';
            self::assertTrue($event->save(false));
            self::assertNull($event->latitude);
            self::assertNull(Events::find()->select('longitude')->where(['id' => $event->id])->scalar());
            $event->location = 'по назначению';
            self::assertTrue($event->save(false));
            self::assertNull($event->longitude);

            $geocoder = new EventGeocoder($client);
            self::assertNull($geocoder->fill($event->id, 'Орёл'));
            self::assertNull($geocoder->fill($event->id, 'неизвестно'));
            self::assertNull($geocoder->fill($other->id, 'неизвестно'));
        } finally {
            Yii::$app = $previousApp;
            Yii::$container = $container;
        }
    }
}
