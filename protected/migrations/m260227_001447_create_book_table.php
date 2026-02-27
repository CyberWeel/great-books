<?php

class m260227_001447_create_book_table extends CDbMigration
{
  public function up()
  {
    $this->createTable('tbl_book', array(
      'id' => 'pk',
      'title' => 'string NOT NULL',
      'year' => 'int(4) NOT NULL',
      'description' => 'text',
      'isbn' => 'VARCHAR(20)',
      'cover_image' => 'VARCHAR(255)',
    ));
  }

  public function down()
  {
    $this->dropTable('tbl_book');
  }

  /*
  // Use safeUp/safeDown to do migration with transaction
  public function safeUp()
  {
  }

  public function safeDown()
  {
  }
  */
}