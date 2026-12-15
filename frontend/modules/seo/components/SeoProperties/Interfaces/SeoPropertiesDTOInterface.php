<?php

declare(strict_types=1);

namespace frontend\modules\seo\components\SeoProperties\Interfaces;

/**
 * Интерфейс для установки значений мета свойств в объектах передачи данных.
 */
interface SeoPropertiesDTOInterface
{
    /**
     * Фильтрация массива свойств, удаление пустых значений
     * @return array
     */
    public function getPropertiesArray(): array;

    /**
     * Генерация массива, ключом которого является название свойства с установленным значением
     * @return array
     */
    public function mapPropertiesToArray(): array;
}
