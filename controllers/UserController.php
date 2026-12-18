<?php

namespace app\controllers;

use app\models\Role;
use app\models\User;
use app\models\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

/**
 * UserRecordController implements the CRUD actions for UserRecord model.
 */
class UserController extends Controller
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
                    'rules' => [
                        ['allow' => true, 'actions' => ['create'], 'roles' => ['?']],
                        [
                            'allow' => true,
                            'roles' => ['@'],
                            'matchCallback' => function () {
                                return \Yii::$app->user->identity->isAdmin();
                            },
                        ],
                    ],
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
     * Lists all UserRecord models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single UserRecord model.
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
     * Creates a new UserRecord model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new User();
        $model->scenario = 'register';
        $identity = \Yii::$app->user->identity;
        $isAdmin = $identity && $identity->isAdmin();
        $roles = [];

        if ($isAdmin) {
            $roles = ArrayHelper::map(Role::find()->all(), 'id', 'name');
        } else {
            $clientRole = null;
            foreach (Role::find()->orderBy('id')->all() as $role) {
                if (in_array(mb_strtolower(trim($role->name)), ['user', 'клиент'], true)) {
                    $clientRole = $role;
                    break;
                }
            }
            if (!$clientRole) {
                throw new \yii\web\ServerErrorHttpException('В базе данных отсутствует роль клиента.');
            }
            $model->role_id = $clientRole->id;
        }

        if ($model->load($this->request->post())) {
            if (!$isAdmin) {
                // Не доверяем role_id, переданному из браузера.
                $model->role_id = $clientRole->id;
            }
            if ($model->save()) {
                if (!$isAdmin) {
                    \Yii::$app->session->setFlash('success', 'Регистрация завершена. Войдите в аккаунт.');
                    return $this->redirect(['/site/login']);
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    /**
     * Updates an existing UserRecord model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        $roles = ArrayHelper::map(Role::find()->all(), 'id', 'name');
        return $this->render('update', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    /**
     * Deletes an existing UserRecord model.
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
     * Finds the UserRecord model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
