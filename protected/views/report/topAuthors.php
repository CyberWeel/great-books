<h1>Топ-10 авторов за <?php echo CHtml::encode($year); ?> год</h1>

<?php echo CHtml::beginForm('', 'get'); ?>
  Год: <?php echo CHtml::textField('year', $year); ?>
  <?php echo CHtml::submitButton('Показать'); ?>
<?php echo CHtml::endForm(); ?>

<table>
  <tr>
    <th>Автор</th>
    <th>Количество книг</th>
  </tr>
  <?php foreach ($authors as $author): ?>
    <tr>
      <td><?php echo CHtml::encode($author['full_name']); ?></td>
      <td><?php echo $author['book_count']; ?></td>
    </tr>
  <?php endforeach; ?>
</table>