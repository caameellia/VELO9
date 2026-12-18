<?php

use yii\db\Migration;

class m261210_120000_create_velorent_tables extends Migration
{
    public function safeUp()
    {
        $options = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
        $this->createTable('bike_type', [
            'id' => $this->primaryKey(),
            'type' => $this->string(255)->notNull(),
            'description' => $this->text(),
        ], $options);
        $this->createTable('bike_status', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ], $options);
        $this->createTable('rental_status', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ], $options);
        $this->createTable('role', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
        ], $options);
        $this->createTable('user', [
            'id' => $this->primaryKey(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'phone' => $this->string(20),
            'role_id' => $this->integer()->notNull(),
        ], $options);
        $this->createTable('bike', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'type_id' => $this->integer()->notNull(),
            'status_id' => $this->integer()->notNull(),
            'image' => $this->string(255),
        ], $options);
        $this->createTable('rental', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'bike_id' => $this->integer()->notNull(),
            'start_time' => $this->dateTime()->notNull(),
            'end_time' => $this->dateTime()->notNull(),
            'status_id' => $this->integer()->notNull(),
        ], $options);

        $links = [
            ['user', 'role_id', 'role'],
            ['bike', 'type_id', 'bike_type'],
            ['bike', 'status_id', 'bike_status'],
            ['rental', 'user_id', 'user'],
            ['rental', 'bike_id', 'bike'],
            ['rental', 'status_id', 'rental_status'],
        ];
        foreach ($links as [$table, $column, $parent]) {
            $this->createIndex("idx-$table-$column", $table, $column);
            $this->addForeignKey("fk-$table-$column", $table, $column, $parent, 'id', 'RESTRICT', 'CASCADE');
        }

        $this->batchInsert('bike_type', ['id', 'type', 'description'], [
            [1, 'Городской', 'Для парков и ровных дорожек'],
            [2, 'Туристический', 'Для длинных прогулок'],
            [3, 'Горный', 'Для грунтовых троп и подъёмов'],
        ]);
        $this->batchInsert('bike_status', ['id', 'status'], [[1, 'Доступен'], [2, 'В аренде'], [3, 'На обслуживании']]);
        $this->batchInsert('rental_status', ['id', 'status'], [[1, 'Забронирована'], [2, 'Активна'], [3, 'Завершена'], [4, 'Отменена']]);
        $this->batchInsert('role', ['id', 'name'], [[1, 'admin'], [2, 'user']]);
        $this->insert('user', [
            'id' => 1, 'email' => 'client@example.test',
            'password_hash' => Yii::$app->security->generatePasswordHash('VeloTest2026!'),
            'phone' => '+79000000000', 'role_id' => 1,
        ]);
        $this->batchInsert('bike', ['id', 'name', 'type_id', 'status_id', 'image'], [
            [1, 'VELO City', 1, 1, 'images/bike.jpg'],
            [2, 'VELO Tour', 2, 1, 'images/touring.jpg'],
            [3, 'VELO Trail', 3, 1, 'images/forest.jpg'],
        ]);
        $this->insert('rental', [
            'user_id' => 1, 'bike_id' => 1,
            'start_time' => '2026-12-01 10:00:00',
            'end_time' => '2026-12-01 12:00:00', 'status_id' => 3,
        ]);
    }

    public function safeDown()
    {
        foreach (['rental', 'bike', 'user', 'role', 'rental_status', 'bike_status', 'bike_type'] as $table) {
            $this->dropTable($table);
        }
    }
}
