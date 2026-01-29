<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Book;
use app\services\contracts\BookServiceInterface;
use app\services\contracts\ImageStorageInterface;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\Pagination;
use yii\filters\Cors;
use yii\rest\ActiveController;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

final class BookController extends ActiveController
{
    public $modelClass = Book::class;
    public $enableCsrfValidation = false;

    public BookServiceInterface $bookService;
    public ImageStorageInterface $imageStorage;

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'OPTIONS'],
                'Access-Control-Allow-Credentials' => false,
                'Access-Control-Max-Age' => 3600,
                'Access-Control-Request-Headers' => ['*'],
            ],
        ];

        return $behaviors;
    }

    public function actions(): array
    {
        $actions = parent::actions();

        unset($actions['delete'], $actions['update'], $actions['create']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    public function prepareDataProvider(): ActiveDataProvider
    {
        $request = Yii::$app->request;
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('perPage', 20);

        $pagination = new Pagination([
            'pageParam' => 'page',
            'pageSizeParam' => 'perPage',
            'pageSize' => min(max($perPage, 1), 100),
            'validatePage' => true,
        ]);
        $pagination->setPage(max($page - 1, 0));

        return new ActiveDataProvider([
            'query' => Book::find()->orderBy(['id' => SORT_DESC]),
            'pagination' => $pagination,
        ]);
    }

    public function actionCreate()
    {
        $request = Yii::$app->request;
        $uploaded = UploadedFile::getInstanceByName('image');
        if ($uploaded === null) {
            throw new BadRequestHttpException('Image is required.');
        }

        $model = $this->bookService->create($request->post(), $uploaded);

        if ($model->hasErrors()) {
            Yii::$app->response->statusCode = 422;
            return $model->getErrors();
        }

        Yii::$app->response->statusCode = 201;
        return $model;
    }

    public function actionImage(string $name): Response
    {
        if (!$this->imageStorage->exists($name)) {
            throw new NotFoundHttpException('Image not found.');
        }

        $path = $this->imageStorage->path($name);
        $mimeType = $this->imageStorage->mimeType($name);

        return Yii::$app->response->sendFile($path, basename($name), [
            'inline' => true,
            'mimeType' => $mimeType,
        ]);
    }
}
