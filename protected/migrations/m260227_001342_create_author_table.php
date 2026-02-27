<?php

class m260227_001342_create_author_table extends CDbMigration
{
  public function up()
  {
    $this->createTable('tbl_author', array(
      'id' => 'pk',
      'full_name' => 'string NOT NULL',
    ));
  }

  public function down()
  {
    $this->dropTable('tbl_author');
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