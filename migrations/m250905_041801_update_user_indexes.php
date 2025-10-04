<?php

use yii\db\Migration;

/**
 * Class m250905_041801_update_user_indexes
 */
class m250905_041801_update_user_indexes extends Migration
{
    public function safeUp()
    {
        // Drop the UNIQUE index on username if it exists
        $this->dropIndex('idx-user-username', '{{%user}}');

        // Recreate username index as NON-unique
        $this->createIndex('idx-user-username', '{{%user}}', 'username', false);

        // Ensure email is UNIQUE
        $this->dropIndex('idx-user-email', '{{%user}}');
        $this->createIndex('idx-user-email', '{{%user}}', 'email', true);
    }

    public function safeDown()
    {
        // Rollback: username back to UNIQUE
        $this->dropIndex('idx-user-username', '{{%user}}');
        $this->createIndex('idx-user-username', '{{%user}}', 'username', true);

        // Rollback: email NON-unique
        $this->dropIndex('idx-user-email', '{{%user}}');
        $this->createIndex('idx-user-email', '{{%user}}', 'email', false);
    }
}
