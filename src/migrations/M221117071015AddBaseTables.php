<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M221117071015AddBaseTables extends Migration
{
    public function safeUp()
    {
        $this->createTable('user', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->unique(),
            'password_hash' => $this->string(),
            'password_reset_token' => $this->string()->unique(),
            'status' => $this->enum('status', ['enabled', 'disabled', 'pending']),
            'type' => $this->enum('type', ['developer', 'master', 'admin', 'customer']),
        ]);

        $this->createTable('admin', [
            'id' => $this->foreignKey('admin.id', 'user.id', type: 'manualPrimaryKey'),
            'name' => $this->string(),
        ]);

        $this->createTable('customer', [
            'id' => $this->foreignKey('customer.id', 'user.id', type: 'manualPrimaryKey'),
            'name' => $this->string(),
            'mobile' => $this->string(),
            'attrs' => $this->json(),
        ]);

        $this->createTable('session', [
            'id' => $this->primaryKey(),
            'user_id' => $this->foreignKey('session.user_id', 'user.id'),
            'token' => $this->string(500)->unique(),
            'os' => $this->string(),
            'browser' => $this->string(),
            'device' => $this->string(),
            'ip' => $this->string(),
            'start_time' => $this->dateTime(),
            'active' => $this->boolean(),
        ]);

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M221117071015AddBaseTables cannot be reverted.\n";

        return false;
    }
}
