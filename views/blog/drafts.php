<?php
use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Draft Blogs';
?>
<div class="blog-drafts">
    <h1><?= $this->title ?></h1>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => function ($model) {
            return $this->render('_item', ['model' => $model]);
        },
        'layout' => "{items}\n{pager}",
    ]) ?>
</div>
