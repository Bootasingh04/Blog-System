<?php

use yii\helpers\Html;

/** @var yii\web\View $this */



$this->title = 'Blog system';
?>
<div class="site-index">

    <!-- <?php if (!Yii::$app->user->isGuest): ?>
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            Hey <?= Html::encode(Yii::$app->user->identity->username) ?> 👋
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?> -->


    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4" style="color: #337ab7"><b>BLOG MANAGEMENT SYSTEM</b></h1>
        <p class="lead mb-4">Check out the latest blogs below or explore categories.</p>

    </div>

    <div class="body-content">

        <div class="d-flex gap-3 flex-wrap">
            
            <?= Html::a('Browse Categories', ['/category/index'], ['class' => 'btn btn-primary btn-lg']) ?>
        </div>
        </div>
    </div>

    <div class="blog-list mt-4">
        <h2 class="mb-3">Latest Blogs</h2>

        <?php if (!empty($blogs)): ?>
            <?php foreach ($blogs as $blog): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h4 class="card-title">
                            <?= Html::a(Html::encode($blog->title), ['/blog/view', 'id' => $blog->id]) ?>
                        </h4>
                        <p class="card-text">
                            <?= Html::encode(mb_substr($blog->content, 0, 150)) ?>...
                        </p>
                        <p class="text-muted">
                            Posted on <?= Yii::$app->formatter->asDatetime($blog->created_at) ?>
                            by <?= Html::encode($blog->author->username ?? 'Unknown') ?>
                        </p>
                        <?= Html::a('Read More', ['/blog/view', 'id' => $blog->id], ['class' => 'btn btn-sm btn-primary']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No blogs available.</p>
        <?php endif; ?>

        <div class="text-center mt-4">
            <?= Html::a('Browse Blogs', ['/blog/index'], ['class' => 'btn btn-primary btn-lg']) ?>
            <?= Html::a('Draft Blogs', ['/blog/drafts'], ['class' => 'btn btn-primary btn-lg']) ?>
        </div>
</div>