<?php

use yii\db\Migration;

class m240101_000002_create_author_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-author-name', '{{%author}}', 'full_name');
    }

    public function safeDown()
    {
        $this->dropTable('{{%author}}');
    }
}
