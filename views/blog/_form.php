<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Category;

/* @var $model app\models\Blog */
/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $categories app\models\Category[] */

$categoryList = ArrayHelper::map($categories, 'id', 'name');
?>

<div class="blog-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'category_id')->dropDownList($categoryList, ['prompt' => 'Select category']) ?>

    <?= $form->field($model, 'content')->textarea(['rows' => 12]) ?>

    <?= $form->field($model, 'status')->radioList([
        0 => 'Draft',
        1 => 'Published'
    ]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Create' : 'Update',
            ['class' => 'btn btn-success']
        ) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
