<?php

use yii\db\Migration;

class m240101_000005_create_subscription_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->defaultValue(null),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk-subscription-user', '{{%subscription}}', 'user_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-subscription-author', '{{%subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-subscription-author-phone', '{{%subscription}}', ['author_id', 'phone'], true);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-subscription-author', '{{%subscription}}');
        $this->dropForeignKey('fk-subscription-user', '{{%subscription}}');
        $this->dropTable('{{%subscription}}');
    }
}
