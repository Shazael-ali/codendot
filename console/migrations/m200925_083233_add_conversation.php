<?php

use cnd\core\components\Migration;

/**
 * Class m200925_083233_add_conversation
 */
class m200925_083233_add_conversation extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('conversation', [
            'id' => $this->primaryKey(),
            'client' => $this->string(),
            'name' => $this->string(),
            'from_admin' => $this->boolean(),
            'message' => $this->text(),
            'file' => $this->text(),
            'extension' => $this->string(),
            'size' => $this->string(),
            'date_time' => $this->dateTime(),
        ]);

        $this->safeOperation(function () {
            $this->createIndex('conversation_client', '{{%conversation}}', 'client');
        });
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200925_083233_add_conversation cannot be reverted.\n";

        return false;
    }
}
