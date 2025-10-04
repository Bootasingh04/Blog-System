<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * Class Blog
 * @package app\models
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property int $status
 * @property int $category_id
 * @property int $created_by
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $published_at
 */
class Blog extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog}}';
    }

    public function rules()
    {
        return [
            [['title', 'content', 'category_id'], 'required'],
            [['content'], 'string'],
            [['status', 'category_id', 'created_by', 'created_at', 'updated_at', 'published_at'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function behaviors()
    {
        return [
            // created_at and updated_at
            [
                'class' => TimestampBehavior::class,
                'value' => time(),
            ],
            // created_by
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => false,
            ],
        ];
    }

    /**
     * set published_at automatically if status becomes published (1)
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->status == 1 && empty($this->published_at)) {
            $this->published_at = time();
        }

        return true;
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Status',
            'category_id' => 'Category',
            'created_by' => 'Author',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'published_at' => 'Published At',
        ];
    }

    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }
}
