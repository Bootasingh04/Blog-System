<?php

namespace app\controllers;

use Yii;
use app\models\Blog;
use app\models\Category;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;

class BlogController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete', 'manage'],
                'rules' => [
                    [
                        'actions' => ['create', 'update', 'delete', 'manage'],
                        'allow' => true,
                        'roles' => ['@'], // only logged in users
                    ],
                ],
            ],
        ];
    }

    /**
     * Public list of published posts
     */
    public function actionIndex()
    {
        $query = Blog::find()
            ->with(['author', 'category'])
            ->where(['status' => 1])
            ->orderBy(['created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionDrafts()
    {
    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => Blog::find()->where(['status' => 0])->orderBy(['created_at' => SORT_DESC]),
        'pagination' => [
            'pageSize' => 10,
        ],
    ]);

    return $this->render('drafts', [
        'dataProvider' => $dataProvider,
    ]);
    }


    /**
     * View single post (drafts visible only to their author)
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        if ($model->status == 0 && (Yii::$app->user->isGuest || Yii::$app->user->id != $model->created_by)) {
            throw new NotFoundHttpException('The requested post does not exist.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Create a post (authenticated users only)
     */
    public function actionCreate()
    {
        $model = new Blog();
        $categories = Category::find()->where(['status' => 1])->orderBy('name')->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Post created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Update a post (only the author can update)
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->id != $model->created_by) {
            throw new ForbiddenHttpException('You are not allowed to update this post.');
        }

        $categories = Category::find()->where(['status' => 1])->orderBy('name')->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Post updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    /**
     * Delete a post (only the author can delete)
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->id != $model->created_by) {
            throw new ForbiddenHttpException('You are not allowed to delete this post.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Post deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the Blog model by ID.
     */
    protected function findModel($id)
    {
        if (($model = Blog::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
