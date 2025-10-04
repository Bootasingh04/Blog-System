<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\SignupForm;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'], // only logged in users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }


    public function actionIndex()
    {
        $blogs = \app\models\Blog::find()
            ->where(['status' => 1]) // only published
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(5) // show latest 5 blogs, adjust as needed
            ->all();

        return $this->render('index', [
            'blogs' => $blogs,
        ]);
    }


    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionContact()
    {
        $model = new \app\models\ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('contactFormSubmitted', true);
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }
            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }



    public function actionLogin()
      {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            Yii::$app->session->setFlash(
                'welcome',
                'Hey ' . Yii::$app->user->identity->username . ' 👋 Welcome back!'
            );
            return $this->goBack();
        }

        return $this->render('login', ['model' => $model]);
      }


    public function actionSignup()
    {
    $model = new SignupForm();

    if ($model->load(Yii::$app->request->post()) && ($user = $model->signup())) {
        // ✅ Auto-login after signup
        if (Yii::$app->user->login($user, 0)) {
            Yii::$app->session->setFlash('success', 'Welcome, ' . $user->username . '! Your account has been created and you are now logged in.');
            return $this->goHome();
        }

        // fallback in case login fails
        Yii::$app->session->setFlash('error', 'Account created but login failed. Please login manually.');
        return $this->redirect(['site/login']);
    }

    return $this->render('signup', ['model' => $model]);
    }


    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
