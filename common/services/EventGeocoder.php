<?php

declare(strict_types=1);

namespace common\services;

use common\modules\content\models\Events;
use yii\db\Query;

final class EventGeocoder
{
    private ?array $coordinates = null;

    public function __construct(private GeoNamesClient $client)
    {
    }

    /** Заполняет только пустые координаты, если место за время запроса не изменилось. */
    public function fill(int $id, string $location): ?array
    {
        $city = GeoNamesClient::normalize($location);
        if (in_array($city, ['', 'по назначению', 'уточняется', 'место уточняется'], true)) {
            return null;
        }

        if ($this->coordinates === null) {
            $this->coordinates = [];
            $known = (new Query())->select(['location', 'latitude', 'longitude'])->distinct()
                ->from(Events::tableName())
                ->where(['between', 'latitude', -90, 90])
                ->andWhere(['between', 'longitude', -180, 180])
                ->all();
            foreach ($known as $row) {
                $key = GeoNamesClient::normalize($row['location']);
                $this->coordinates[$key] = ['latitude' => $row['latitude'], 'longitude' => $row['longitude']];
            }
        }

        // Запоминаем и неудачные поиски на время одного прохода консольной команды.
        if (!array_key_exists($city, $this->coordinates)) {
            $this->coordinates[$city] = $this->client->findCity($city);
        }
        $point = $this->coordinates[$city];
        if ($point === null) {
            return null;
        }

        $updated = Events::updateAll($point + ['updated_at' => time()], [
            'and',
            ['id' => $id, 'location' => $location],
            ['or', ['latitude' => null], ['longitude' => null]],
        ]);
        return $updated ? $point : null;
    }
}
