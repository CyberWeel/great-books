<?php
/* @var $this AuthorController */
/* @var $model Author */

$this->breadcrumbs=array(
	'Authors'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Author', 'url'=>array('index')),
	array('label'=>'Create Author', 'url'=>array('create')),
	array('label'=>'Update Author', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Author', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Author', 'url'=>array('admin')),
);
?>

<h1>View Author #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'full_name',
	),
)); ?>

<?php # if (Yii::app()->user->isGuest): ?>
	<h3>Подписаться на новые книги этого автора</h3>
	<?php echo CHtml::beginForm(array('author/subscribe', 'id'=>$model->id), 'post'); ?>
	<?php echo CHtml::textField('phone', '', array('placeholder' => 'Номер телефона')); ?>
	<?php echo CHtml::submitButton('Подписаться'); ?>
	<?php echo CHtml::endForm(); ?>
<?php # endif; ?>
