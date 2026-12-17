<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Category;
use app\models\CommentForm;
use app\models\LoginForm;
use app\models\Post;
use app\models\Review;
use app\models\SignupForm;
use app\models\Tag;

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
                        'roles' => ['@'],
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
        ];
    }

    
    public function actionIndex($category = null, $tag = null)
    {
        $query = Post::find()->with(['category', 'author', 'tags'])->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC]);

        $activeCategory = null;
        if ($category !== null) {
            $activeCategory = Category::findOne(['slug' => $category]);
            if ($activeCategory) {
                $query->andWhere(['category_id' => $activeCategory->id]);
            }
        }

        $activeTag = null;
        if ($tag !== null) {
            $activeTag = Tag::findOne(['name' => $tag]);
            if ($activeTag) {
                $query->innerJoin('{{%post_tags}} pt', 'pt.post_id = {{%posts}}.id')
                    ->andWhere(['pt.tag_id' => $activeTag->id]);
            }
        }

        $posts = $query->all();
        $categories = Category::find()->all();
        $tags = Tag::find()->all();

        return $this->render('index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $activeCategory,
            'activeTag' => $activeTag,
        ]);
    }

    
    public function actionPost($id)
    {
        $post = Post::find()->where(['id' => $id])->with(['category', 'author', 'tags'])->one();
        if (!$post) {
            throw new NotFoundHttpException('Запитану спортивну статтю не знайдено.');
        }

        $post->updateCounters(['views_count' => 1]);

        $rootReviews = Review::find()
            ->where(['post_id' => $post->id, 'parent_id' => null])
            ->with('replies')
            ->orderBy(['created_at' => SORT_ASC])
            ->all();

        return $this->render('post', [
            'post' => $post,
            'rootReviews' => $rootReviews,
        ]);
    }

    
    public function actionComment($id = 1, $parent_id = null)
    {
        $post = Post::findOne($id) ?? Post::find()->one();
        if (!$post) {
            throw new NotFoundHttpException('Публікацію для коментування не знайдено.');
        }

        $model = new CommentForm();
        $model->post_id = $post->id;
        if ($parent_id !== null) {
            $model->parent_id = (int)$parent_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            $result = $model->processAndSave();
            if ($result !== null) {
                Yii::$app->session->setFlash('success', 'Ваш відгук успішно збережено та оброблено системою!');
                return $this->render('comment-result', [
                    'post' => $post,
                    'result' => $result,
                ]);
            }
        }

        return $this->render('comment', [
            'model' => $model,
            'post' => $post,
        ]);
    }

    
    public function actionStats()
    {
        $statistics = Review::getPostsStatistics();
        $leaderboard = Review::getPostsRatingLeaderboard();

        return $this->render('stats', [
            'statistics' => $statistics,
            'leaderboard' => $leaderboard,
        ]);
    }

    
    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user !== null) {
                Yii::$app->user->login($user);
                Yii::$app->session->setFlash('success', 'Реєстрація пройшла успішно! Ласкаво просимо до SportPulse.');
                return $this->goHome();
            }
        }

        return $this->render('signup', [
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
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
