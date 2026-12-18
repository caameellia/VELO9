<?php

namespace app\controllers;

use app\models\Rental;
use app\models\RentalSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\models\Bike;
use app\models\RentalStatus;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
/**
 * RentalController implements the CRUD actions for Rental model.
 */
class RentalController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [['allow' => true, 'roles' => ['@']]],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Rental models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Rental model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Rental model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Rental();

        $identity = Yii::$app->user->identity;
        if (!$identity->isAdmin()) {
            $model->user_id = $identity->id;
        }
        if ($model->load(Yii::$app->request->post())) {
            if (!$identity->isAdmin()) {
                $model->user_id = $identity->id;
            }
            if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        }

        return $this->render('create', array_merge(['model' => $model], $this->formLists()));
    }

    private function formLists()
    {
        return [
            'bikes' => ArrayHelper::map(Bike::find()->orderBy('name')->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->orderBy('id')->all(), 'id', 'status'),
            'users' => Yii::$app->user->identity->isAdmin() ? ArrayHelper::map(User::find()->orderBy('email')->all(), 'id', 'email') : [],
        ];
    }

    /**
     * Updates an existing Rental model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', array_merge(['model' => $model], $this->formLists()));
    }

    /**
     * Deletes an existing Rental model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Rental model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Rental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            $identity = Yii::$app->user->identity;
            if (!$identity || (!$identity->isAdmin() && (int)$model->user_id !== (int)$identity->id)) {
                throw new ForbiddenHttpException('У вас нет доступа к чужой заявке.');
            }
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
