<?php

namespace app\controllers;

use Yii;
use app\models\Category;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;

class CategoryController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'create', 'update', 'delete', 'view'],
                'rules' => [
                    [
                        'actions' => ['index', 'view'],   // allow everyone
                        'allow' => true,
                        'roles' => ['?', '@'], // guests + logged-in
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'], // restrict to logged-in only
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * List all categories
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Category::find()->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View category details
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Create new category
     */
    public function actionCreate()
    {
        $model = new Category();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * Update category
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // ensure only creator can update
        if ($model->created_by !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to update this category.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Delete category
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // ensure only creator can delete
        if ($model->created_by !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to delete this category.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Category deleted.');
        return $this->redirect(['index']);
    }

    /**
     * Find category by ID
     */
    protected function findModel($id)
    {
        if (($model = Category::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested category does not exist.');
    }
}
