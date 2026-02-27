<?php

class m260227_011040_create_user_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('tbl_user', array(
			'id' => 'pk',
			'username' => 'string NOT NULL',
			'password' => 'string NOT NULL',
			'email' => 'string',
			'created_at' => 'datetime',
		), 'ENGINE=InnoDB DEFAULT CHARSET=utf8');

		$this->insert('tbl_user', array(
			'username' => 'nick',
			'password' => CPasswordHelper::hashPassword('1234'),
			'email' => 'cyberweel.work@gmail.com',
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function down()
	{
		$this->dropTable('tbl_user');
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