<?php

declare(strict_types=1);

namespace common\services;

use RuntimeException;
use Yii;

class GeoNamesClient
{
    /** @return array{latitude: float, longitude: float}|null */
    public function findCity(string $city): ?array
    {
        $city = self::normalize($city);
        $data = $this->request($city);
        if (isset($data['status']) || !is_array($data['geonames'] ?? null)) {
            throw new RuntimeException('Ошибка GeoNames, код ' . (int) ($data['status']['value'] ?? 0));
        }

        // Старые названия и переводы одного города могут совпадать с именем другого.
        $places = $data['geonames'];
        if ((int) ($data['totalResultsCount'] ?? count($places)) > count($places)) {
            return null;
        }
        $matches = [];
        foreach ($places as $place) {
            if (($place['fcl'] ?? '') !== 'P'
                || ($place['fcode'] ?? '') === 'PPLX'
                || self::normalize($place['name'] ?? '') !== $city) {
                continue;
            }
            $matches[] = $place;
        }
        if (count($matches) !== 1) {
            return null;
        }

        $lat = $matches[0]['lat'] ?? null;
        $lng = $matches[0]['lng'] ?? null;
        if (!is_numeric($lat) || !is_numeric($lng) || abs((float) $lat) > 90 || abs((float) $lng) > 180) {
            return null;
        }

        return ['latitude' => (float) $lat, 'longitude' => (float) $lng];
    }

    public static function normalize(string $location): string
    {
        $name = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $location)));
        return str_replace('ё', 'е', preg_replace('/^(?:г\.\s*|город\s+|г\s+)/u', '', $name));
    }

    protected function request(string $city): array
    {
        $username = trim(Yii::$app->params['geonamesUsername']);
        if ($username === '') {
            throw new RuntimeException('Укажите geonamesUsername в common/config/params-local.php или GEONAMES_USERNAME.');
        }
        $query = http_build_query([
            'username' => $username,
            'name_equals' => $city,
            'lang' => 'ru',
            'countryBias' => 'RU',
            'featureClass' => 'P',
            'cities' => 'cities1000',
            'maxRows' => 10,
        ]);
        $curl = curl_init('https://secure.geonames.org/searchJSON?' . $query);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 4,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        $body = curl_exec($curl);
        if (!is_string($body)) {
            throw new RuntimeException('GeoNames недоступен, ошибка cURL ' . curl_errno($curl));
        }

        $data = json_decode($body, true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($data) || (curl_getinfo($curl, CURLINFO_HTTP_CODE) !== 200 && !isset($data['status']))) {
            throw new RuntimeException('Неожиданный ответ GeoNames.');
        }
        return $data;
    }
}
