<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Book extends ActiveRecord
{
    public $photoFile;
    public $authorIds = [];

    public function init()
    {
        parent::init();
        $this->authorIds = [];
    }

    public static function tableName()
    {
        return '{{%book}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'bookNotification' => \app\behaviors\BookNotificationBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['title', 'year'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => date('Y') + 1],
            [['title', 'isbn'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['photo'], 'string', 'max' => 500],
            [['photoFile'], 'file', 'extensions' => 'jpg, jpeg, png, gif, webp', 'maxSize' => 1024 * 1024 * 5],
            [['authorIds'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'photo' => 'Фото',
            'photoFile' => 'Загрузить фото',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function getAuthorIds()
    {
        return $this->authors ? array_column($this->authors, 'id') : [];
    }

    public function afterSave($insert, $changedAttributes = [])
    {
        parent::afterSave($insert, $changedAttributes);
        
        if ($this->authorIds !== null) {
            $this->updateAuthors();
        }
    }

    private function updateAuthors()
    {
        $currentIds = $this->getAuthorIds();
        $newIds = array_map('intval', (array)$this->authorIds);

        $toRemove = array_diff($currentIds, $newIds);
        $toAdd = array_diff($newIds, $currentIds);

        foreach ($toRemove as $id) {
            $author = Author::findOne($id);
            if ($author) {
                $this->unlink('authors', $author, true);
            }
        }

        foreach ($toAdd as $id) {
            $author = Author::findOne($id);
            if ($author) {
                $this->link('authors', $author);
            }
        }
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->photoFile) {
            $uploadPath = Yii::getAlias('@webroot/uploads/books');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileName = uniqid() . '.' . $this->photoFile->extension;
            if ($this->photoFile->saveAs($uploadPath . '/' . $fileName)) {
                $this->photo = '/uploads/books/' . $fileName;
            }
        }

        return true;
    }

    public function afterDelete()
    {
        if ($this->photo && file_exists(Yii::getAlias('@webroot') . $this->photo)) {
            unlink(Yii::getAlias('@webroot') . $this->photo);
        }

        parent::afterDelete();
    }

    public static function findBooksByAuthor($authorId)
    {
        return self::find()
            ->innerJoin('book_author', 'book_author.book_id = book.id')
            ->where(['book_author.author_id' => $authorId])
            ->orderBy('year DESC')
            ->all();
    }
}
