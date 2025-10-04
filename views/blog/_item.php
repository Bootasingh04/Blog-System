<?php
use yii\helpers\Html;
use yii\helpers\StringHelper;

/* @var $model app\models\Blog */
?>
<div class="blog-item mb-4">
    <h2><?= Html::a(Html::encode($model->title), ['view', 'id' => $model->id]) ?></h2>
    <p class="text-muted">
        By <?= Html::encode($model->author->username ?? 'Unknown') ?>
        in <?= Html::encode($model->category->name ?? 'Uncategorized') ?>
        — <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
    </p>
    <div><?= nl2br(Html::encode(StringHelper::truncateWords(strip_tags($model->content), 40))) ?></div>
    <p><?= Html::a('Read more', ['view', 'id' => $model->id], ['class' => 'btn btn-link']) ?></p>
</div>
<hr>
