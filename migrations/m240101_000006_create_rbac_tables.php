<?php

use yii\db\Migration;

class m240101_000006_create_rbac_tables extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%auth_rule}}', [
            'name' => $this->string(64)->notNull(),
            'data' => $this->binary(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
        $this->addPrimaryKey('pk-auth-rule', '{{%auth_rule}}', ['name']);

        $this->createTable('{{%auth_item}}', [
            'name' => $this->string(64)->notNull(),
            'type' => $this->smallInteger()->notNull(),
            'description' => $this->text(),
            'rule_name' => $this->string(64),
            'data' => $this->binary(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
        $this->addPrimaryKey('pk-auth-item', '{{%auth_item}}', ['name']);
        $this->createIndex('idx-auth-item-type', '{{%auth_item}}', 'type');

        $this->createTable('{{%auth_item_child}}', [
            'parent' => $this->string(64)->notNull(),
            'child' => $this->string(64)->notNull(),
        ], $tableOptions);
        $this->addPrimaryKey('pk-auth-item-child', '{{%auth_item_child}}', ['parent', 'child']);
        $this->addForeignKey('fk-auth-item-child-parent', '{{%auth_item_child}}', 'parent', '{{%auth_item}}', 'name', 'CASCADE', 'RESTRICT');
        $this->addForeignKey('fk-auth-item-child-child', '{{%auth_item_child}}', 'child', '{{%auth_item}}', 'name', 'CASCADE', 'RESTRICT');

        $this->createTable('{{%auth_assignment}}', [
            'item_name' => $this->string(64)->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
        ], $tableOptions);
        $this->addPrimaryKey('pk-auth-assignment', '{{%auth_assignment}}', ['item_name', 'user_id']);
        $this->addForeignKey('fk-auth-assignment-item', '{{%auth_assignment}}', 'item_name', '{{%auth_item}}', 'name', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-auth-assignment-user', '{{%auth_assignment}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-auth-assignment-user', '{{%auth_assignment}}');
        $this->dropForeignKey('fk-auth-assignment-item', '{{%auth_assignment}}');
        $this->dropTable('{{%auth_assignment}}');

        $this->dropForeignKey('fk-auth-item-child-child', '{{%auth_item_child}}');
        $this->dropForeignKey('fk-auth-item-child-parent', '{{%auth_item_child}}');
        $this->dropTable('{{%auth_item_child}}');

        $this->dropTable('{{%auth_item}}');
        $this->dropTable('{{%auth_rule}}');
    }
}
