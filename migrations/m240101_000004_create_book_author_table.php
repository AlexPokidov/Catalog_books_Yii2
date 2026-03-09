<?php

use yii\db\Migration;

class m240101_000004_create_book_author_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%book_author}}', [
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addPrimaryKey('pk-book-author', '{{%book_author}}', ['book_id', 'author_id']);
        $this->addForeignKey('fk-book-author-book', '{{%book_author}}', 'book_id', '{{%book}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-book-author-author', '{{%book_author}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-book-author-author', '{{%book_author}}');
        $this->dropForeignKey('fk-book-author-book', '{{%book_author}}');
        $this->dropTable('{{%book_author}}');
    }
}
