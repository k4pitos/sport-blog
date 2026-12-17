<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use app\models\Category;
use app\models\Post;

class PostController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function () {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAuthor();
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Post::find()->with(['category', 'author'])->orderBy(['id' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    
    public function actionCreate()
    {
        $model = new Post();
        $model->date = date('Y-m-d');
        $model->user_id = Yii::$app->user->id ?? 1;

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            $model->user_id = Yii::$app->user->id ?? 1;

            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->validate()) {
                    if (!$model->uploadImage()) {
                        throw new \RuntimeException('Не вдалося зберегти файл зображення на сервері.');
                    }

                    if ($model->save(false)) {
                        $model->syncTags();
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Спортивну публікацію успішно створено та збережено!');
                        return $this->redirect(['index']);
                    }
                }
                $transaction->rollBack();
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Помилка збереження публікації: ' . $e->getMessage());
            }
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => Category::find()->all(),
        ]);
    }

    
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->loadTagsInput();

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->validate()) {
                    if (!$model->uploadImage()) {
                        throw new \RuntimeException('Помилка під час оновлення зображення.');
                    }

                    if ($model->save(false)) {
                        $model->syncTags();
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Зміни у статті успішно збережено!');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
                $transaction->rollBack();
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Помилка оновлення: ' . $e->getMessage());
            }
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => Category::find()->all(),
        ]);
    }

    
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Публікацію видалено з бази даних.');

        return $this->redirect(['index']);
    }

    protected function findModel($id): Post
    {
        if (($model = Post::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запитану публікацію не знайдено.');
    }
}
