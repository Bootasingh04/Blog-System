<?php
/* @var $this yii\web\View */
/* @var $model app\models\Blog */
/* @var $categories app\models\Category[] */

$this->title = 'Update Post: ' . $model->title;
?>
<div class="blog-update">
    <h1><?= $this->title ?></h1>
    <?= $this->render('_form', ['model' => $model, 'categories' => $categories]) ?>
</div>
