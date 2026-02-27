<?php

/**
 * This is the model class for table "{{book}}".
 *
 * The followings are the available columns in table '{{book}}':
 * @property integer $id
 * @property string $title
 * @property integer $year
 * @property string $description
 * @property string $isbn
 * @property string $cover_image
 *
 * The followings are the available model relations:
 * @property Author[] $tblAuthors
 */
class Book extends CActiveRecord
{
	private $_authorIds = array();

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Book the static model class
	 */
	public static function model($className=__CLASS__)
  {
		return parent::model($className);
  }

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'tbl_book';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
  public function rules()
  {
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
    return array(
      array('title, year', 'required'),
      array('year', 'numerical', 'integerOnly'=>true),
      array('title', 'length', 'max'=>255),
      array('isbn', 'length', 'max'=>20),
      array('cover_image', 'length', 'max'=>255),
      array('description', 'safe'),
      array('authorIds', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
      array('id, title, year, description, isbn, cover_image', 'safe', 'on'=>'search'),
    );
  }

	/**
	 * @return array relational rules.
	 */
  public function relations()
  {
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
    return array(
      'authors' => array(self::MANY_MANY, 'Author', 'tbl_book_author(book_id, author_id)'),
    );
  }

  public function getAuthorIds()
  {
    if (empty($this->_authorIds) && !$this->isNewRecord) {
			$ids = array();

			foreach ($this->authors as $author) {
				$ids[] = $author->id;
      }

      return $ids;
    }

    return $this->_authorIds;
  }

  public function setAuthorIds($value)
  {
		$this->_authorIds = $value;
  }

  protected function afterSave()
	{
		$command = Yii::app()->db->createCommand();
		$command->delete('tbl_book_author', 'book_id=:book_id', array(':book_id'=>(int)$this->id));

		if (!empty($this->_authorIds)) {
			foreach ($this->_authorIds as $authorId) {
				$command = Yii::app()->db->createCommand();
				$command->insert('tbl_book_author', array(
					'book_id'=>(int)$this->id,
					'author_id'=>(int)$authorId,
				));
			}
		}

		parent::afterSave();
	}

  public function attributeLabels()
  {
    return array(
      'id' => 'ID',
      'title' => 'Название',
      'year' => 'Год выпуска',
      'description' => 'Описание',
      'isbn' => 'ISBN',
      'cover_image' => 'Обложка',
      'authorIds' => 'Авторы',
    );
  }

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.
		$criteria=new CDbCriteria;
		$criteria->compare('id',$this->id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('year',$this->year);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('isbn',$this->isbn,true);
		$criteria->compare('cover_image',$this->cover_image,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}