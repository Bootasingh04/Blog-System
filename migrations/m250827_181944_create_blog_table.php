<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%blog}}`.
 */
class m250827_181944_create_blog_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%blog}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'content' => $this->text()->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(0), // 0=draft, 1=published
            'category_id' => $this->integer()->notNull(),
            'created_by' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'published_at' => $this->integer()->null(),
        ], $tableOptions);

        // Indexes
        $this->createIndex('idx-blog-category_id', '{{%blog}}', 'category_id');
        $this->createIndex('idx-blog-created_by', '{{%blog}}', 'created_by');

        // Foreign keys
        $this->addForeignKey(
            'fk-blog-category',
            '{{%blog}}',
            'category_id',
            '{{%category}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-blog-created_by',
            '{{%blog}}',
            'created_by',
            '{{%user}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-blog-created_by', '{{%blog}}');
        $this->dropForeignKey('fk-blog-category', '{{%blog}}');
        $this->dropTable('{{%blog}}');
    }
}
