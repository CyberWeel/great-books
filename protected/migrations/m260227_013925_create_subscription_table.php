<?php

class m260227_013925_create_subscription_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('tbl_subscription', array(
			'id' => 'pk',
			'author_id' => 'int NOT NULL',
			'phone' => 'VARCHAR(15) NOT NULL',
			'created_at' => 'datetime',
		));

    $this->addForeignKey('fk_subscription_author', 'tbl_subscription', 'author_id', 'tbl_author', 'id', 'CASCADE', 'RESTRICT');
	}

	public function down()
	{
		$this->dropForeignKey('fk_subscription_author', 'tbl_subscription');
		$this->dropTable('tbl_subscription');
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