<?php

declare(strict_types=1);

namespace backend\modules\content\models\search;

use yii\data\ActiveDataProvider;
use backend\modules\content\models\Events;

final class EventsSearch extends Events
{
    public $dates_range;

    public function rules(): array
    {
        return [
            [['id', 'age_from', 'age_to', 'date_start', 'date_end', 'sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name', 'location', 'level', 'image', 'slug', 'comment', 'dates_range'], 'safe'],
        ];
    }
    
    public function search(array $params, string|null $formName = null): ActiveDataProvider
    {
        $query = Events::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['date_start' => SORT_DESC]],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'age_from' => $this->age_from,
            'age_to' => $this->age_to,
            'date_start' => $this->date_start,
            'date_end' => $this->date_end,
            'sort' => $this->sort,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'location', $this->location])
            ->andFilterWhere(['like', 'level', $this->level])
            ->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'comment', $this->comment]);

        if (!empty($this->dates_range)) {
            $dates = explode(' - ', (string) $this->dates_range);
            $dateStart = strtotime($dates[0] ?? '');
            $dateEnd = strtotime($dates[1] ?? ($dates[0] ?? ''));
            if ($dateStart !== false) {
                $query->andWhere(['>=', 'date_start', $dateStart]);
            }
            if ($dateEnd !== false) {
                $query->andWhere(['<=', 'date_end', $dateEnd + 86399]);
            }
        }

        return $dataProvider;
    }
}
