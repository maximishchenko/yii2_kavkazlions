<?php

declare(strict_types=1);

namespace backend\modules\content\models\search;

use yii\data\ActiveDataProvider;
use backend\modules\content\models\Chronicles;
use common\models\Sort;
use Yii;
use yii\helpers\ArrayHelper;

final class ChroniclesSearch extends Chronicles
{
    /**
     * Год публикации (для фильтрации по году из поля published_at)
     *
     * @var int|string|null $published_year
     */
    public $published_year;

    public function rules(): array
    {
        return [
            [['id', 'category_id', 'sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'published_year'], 'integer'],
            [['name', 'slug', 'image', 'comment', 'description'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'published_year' => Yii::t('app', 'Published Year'),
        ]);
    }

    public function search(array $params, string | null $formName = null): ActiveDataProvider
    {
        $query = Chronicles::find()->joinWith('chroniclesCategory');

        $sortAttributes = array_filter(
            $this->attributes(),
            fn($attribute) => !in_array($attribute, ['published_year', 'category_id'], true)
        );

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => Sort::getBackendDefaultSort(),
                'attributes' => array_merge($sortAttributes, [
                    'published_year' => [
                        'asc' => ['published_at' => SORT_ASC],
                        'desc' => ['published_at' => SORT_DESC],
                    ],
                    'category_id' => [
                        'asc' => ['chroniclesCategory.name' => SORT_ASC],
                        'desc' => ['chroniclesCategory.name' => SORT_DESC],
                    ],
                ]),
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'category_id' => $this->category_id,
            'sort' => $this->sort,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['YEAR(FROM_UNIXTIME(published_at))' => $this->published_year]);

        return $dataProvider;
    }
}
