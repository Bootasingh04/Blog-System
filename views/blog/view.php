<?php
use yii\helpers\Html;

/* @var $model app\models\Blog */
$this->title = $model->title;
?>
<div class="blog-view">
    <h1><?= Html::encode($model->title) ?></h1>

    <p class="text-muted">
        By <?= Html::encode($model->author->username ?? 'Unknown') ?>
        in <?= Html::encode($model->category->name ?? 'Uncategorized') ?>
        — <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
    </p>

    <div class="content">
        <?= nl2br(Html::encode($model->content)) ?>
    </div>

    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->id == $model->created_by): ?>
        <p class="mt-3">
            <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => ['method' => 'post', 'confirm' => 'Are you sure?']
            ]) ?>
        </p>
    <?php endif; ?>
</div>
