<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $dataProvider yii\data\ActiveDataProvider */
$this->title = 'Categories';
?>
<div class="category-index">
    <h1><?= $this->title ?></h1>

    <p><?= Html::a('Create Category', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'name',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status ? 'Active' : 'Inactive';
                },
            ],
            [
                'attribute' => 'author.username',
                'label' => 'Author',
                'value' => function ($model) {
                    return $model->author->username ?? '—';
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('View', ['view', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']);
                    },
                    'update' => function ($url, $model) {
                        if (!Yii::$app->user->isGuest && $model->created_by === Yii::$app->user->id) {
                            return Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']);
                        }
                        return null; // hide if not the creator
                    },
                    'delete' => function ($url, $model) {
                        if (!Yii::$app->user->isGuest && $model->created_by === Yii::$app->user->id) {
                            return Html::a('Delete', ['delete', 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => [
                                    'confirm' => 'Are you sure?',
                                    'method' => 'post',
                                ],
                            ]);
                        }
                        return null; // hide if not the creator
                    },
                ],
            ],
        ],
    ]) ?>
</div>
