<?php

class BookController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // all users
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // authenticated user
				'actions'=>array('create','update','delete','admin'),
				'users'=>array('@'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
    $model=new Book;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Book']))
		{
			$model->attributes=$_POST['Book'];

      if(isset($_POST['authorIds']))
			{
          $model->authorIds = $_POST['authorIds'];
      }

      if($model->save())
      {
          $this->sendSmsNotifications($model);
          $this->redirect(array('view','id'=>$model->id));
      }
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}

	private function sendSmsNotifications($book)
	{
		Yii::log(">>> sendSmsNotifications ВЫЗВАН для книги ID: " . $book->id, 'info', 'application');
    $authorIds = $book->authorIds;
    Yii::log(">>> Авторы книги: " . implode(', ', $authorIds), 'info', 'application');
    $phones = array();
    
    foreach ($authorIds as $authorId) {
			Yii::log(">>> Ищем подписчиков для автора ID: " . $authorId, 'info', 'application');
			$sql = "SELECT phone FROM tbl_subscription WHERE author_id = " . (int)$authorId;
			$result = Yii::app()->db->createCommand($sql)->queryColumn();
			Yii::log(">>> Найдено подписчиков для автора {$authorId}: " . count($result), 'info', 'application');
			$phones = array_merge($phones, $result);
    }
    
    $phones = array_unique($phones);
    Yii::log(">>> Всего уникальных подписчиков: " . count($phones), 'info', 'application');
    
    if (empty($phones)) {
			Yii::log(">>> НЕТ ПОДПИСЧИКОВ, выход", 'info', 'application');
			return;
    }
    
    $message = "Вышла новая книга: {$book->title}";
    
    foreach ($phones as $phone) {
			Yii::log(">>> ОТПРАВЛЯЕМ SMS на {$phone}: {$message}", 'info', 'application');
			$apiKey = 'test';
			$url = "http://smspilot.ru/api.php?send=" . urlencode($message) . "&to=" . urlencode($phone) . "&apikey=" . $apiKey . "&format=json";

			try {
				@file_get_contents($url);
				Yii::log(">>> SMS отправлена на {$phone}", 'info', 'application');
			}
			catch (Exception $e) {
				Yii::log(">>> ОШИБКА отправки SMS: " . $e->getMessage(), 'error', 'application');
			}
    }
    
    Yii::log(">>> sendSmsNotifications ЗАВЕРШЕН", 'info', 'application');
	}

	private function sendSms($phone, $text)
	{
		$apiKey = 'test';
    $text = urlencode($text);
    $phone = urlencode($phone);
    $url = "http://smspilot.ru/api.php?send={$text}&to={$phone}&apikey={$apiKey}&format=json";
    Yii::log("Пытаемся отправить SMS: {$url}", 'info', 'application');
    
    try {
			$result = @file_get_contents($url);
			
			if ($result === false) {
				Yii::log("Ошибка отправки SMS (file_get_contents вернул false)", 'error', 'application');
			}
			else {
				Yii::log("Ответ от smspilot: {$result}", 'info', 'application');
			}
		}
		catch (Exception $e) {
			Yii::log("Исключение при отправке SMS: " . $e->getMessage(), 'error', 'application');
    }
    
    Yii::log("SMS обработка завершена для {$phone}: {$text}", 'info', 'application');
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Book']))
		{
			$model->attributes=$_POST['Book'];

			if (isset($_POST['authorIds']))
			{
			  $model->authorIds = $_POST['authorIds'];
			}

      if($model->save())
      {
        $this->redirect(array('view','id'=>$model->id));
      }
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Book');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Book('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Book']))
			$model->attributes=$_GET['Book'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Book the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Book::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Book $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='book-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
