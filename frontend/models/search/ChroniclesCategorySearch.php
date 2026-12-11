<?php

declare(strict_types=1);

namespace frontend\models\search;

use yii\data\ActiveDataProvider;
use frontend\models\ChroniclesCategory;
use common\models\Sort;

final class ChroniclesCategorySearch extends ChroniclesCategory
{
    public function rules(): array
    {
        return [
            [['id', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name', 'image', 'slug', 'sort', 'comment', 'description'], 'safe'],
        ];
    }

    public function search(array $params, string | null $formName = null): ActiveDataProvider
    {
        $query = ChroniclesCategory::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => Sort::getFrontendDefaultSort()],
        ]);

        $this->load($params, $formName);
        return $dataProvider;
    }
}
