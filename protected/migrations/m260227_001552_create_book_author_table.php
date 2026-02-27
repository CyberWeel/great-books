<?php

class m260227_001552_create_book_author_table extends CDbMigration
{
  public function up()
  {
    $this->createTable('tbl_book_author', array(
      'book_id' => 'int',
      'author_id' => 'int',
      'PRIMARY KEY (book_id, author_id)',
    ));

    $this->addForeignKey('fk_book_author_book', 'tbl_book_author', 'book_id', 'tbl_book', 'id', 'CASCADE', 'RESTRICT');
    $this->addForeignKey('fk_book_author_author', 'tbl_book_author', 'author_id', 'tbl_author', 'id', 'CASCADE', 'RESTRICT');
  }

  public function down()
  {
    $this->dropTable('tbl_book_author');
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