<?php

class ReportController extends Controller
{
	public function actionIndex()
	{
		$this->render('index');
	}

	public function actionTopAuthors($year = null)
	{
		if ($year === null) {
			$year = date('Y');
		}
    
    $sql = "SELECT a.id, a.full_name, COUNT(*) as book_count
            FROM tbl_author a
            JOIN tbl_book_author ba ON a.id = ba.author_id
            JOIN tbl_book b ON ba.book_id = b.id
            WHERE b.year = :year
            GROUP BY a.id
            ORDER BY book_count DESC
            LIMIT 10";
            
    $authors = Yii::app()->db->createCommand($sql)->queryAll(true, array(':year'=>$year));
    
    $this->render('topAuthors', array(
			'authors' => $authors,
			'year' => $year
    ));
	}

	// Uncomment the following methods and override them if needed
	/*
	public function filters()
	{
		// return the filter configuration for this controller, e.g.:
		return array(
			'inlineFilterName',
			array(
				'class'=>'path.to.FilterClass',
				'propertyName'=>'propertyValue',
			),
		);
	}

	public function actions()
	{
		// return external action classes, e.g.:
		return array(
			'action1'=>'path.to.ActionClass',
			'action2'=>array(
				'class'=>'path.to.AnotherActionClass',
				'propertyName'=>'propertyValue',
			),
		);
	}
	*/
}