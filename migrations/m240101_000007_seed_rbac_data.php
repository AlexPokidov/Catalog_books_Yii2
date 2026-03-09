<?php

use yii\db\Migration;

class m240101_000007_seed_rbac_data extends Migration
{
    public function safeUp()
    {
        $now = time();

        $this->insert('{{%auth_item}}', [
            'name' => 'guest',
            'type' => 1,
            'description' => 'Гость (просмотр + подписка)',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->insert('{{%auth_item}}', [
            'name' => 'user',
            'type' => 1,
            'description' => 'Пользователь (CRUD)',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->insert('{{%auth_item}}', [
            'name' => 'manageBooks',
            'type' => 2,
            'description' => 'Управление книгами',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->insert('{{%auth_item}}', [
            'name' => 'manageAuthors',
            'type' => 2,
            'description' => 'Управление авторами',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->batchInsert('{{%auth_item_child}}', ['parent', 'child'], [
            ['user', 'manageBooks'],
            ['user', 'manageAuthors'],
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%auth_item}}', ['name' => 'user']);
        $this->delete('{{%auth_item}}', ['name' => 'guest']);
        $this->delete('{{%auth_item}}', ['name' => 'manageBooks']);
        $this->delete('{{%auth_item}}', ['name' => 'manageAuthors']);
    }
}
