<?php
namespace Fuel\Migrations;

class Repair
{
    public function up()
    {
        // users が無い場合は作成（保険）
        if ( ! \DBUtil::table_exists('users')) {
            \DBUtil::create_table('users', array(
                'id'        => array('constraint' => 11, 'type' => 'int', 'auto_increment' => true),
                'username'  => array('constraint' => 255, 'type' => 'varchar', 'null' => false),
                'password'  => array('constraint' => 255, 'type' => 'varchar', 'null' => false),
                'created_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP')),
                'updated_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')),
            ), array('id'), false, 'InnoDB', 'utf8mb4');
            \DB::query("ALTER TABLE `users` ADD UNIQUE KEY `uniq_username` (`username`)")->execute();
        }

        // notes（ユーザーの学習メモ）
        if ( ! \DBUtil::table_exists('notes')) {
            \DBUtil::create_table('notes', array(
                'id'        => array('constraint' => 11, 'type' => 'int', 'auto_increment' => true),
                'user_id'   => array('constraint' => 11, 'type' => 'int', 'null' => false),
                'title'     => array('constraint' => 255, 'type' => 'varchar', 'null' => false),
                'body'      => array('type' => 'text', 'null' => true),
                'is_public' => array('constraint' => 1, 'type' => 'tinyint', 'null' => false, 'default' => 0),
                'created_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP')),
                'updated_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')),
            ), array('id'), false, 'InnoDB', 'utf8mb4');

            // インデックス
            \DB::query("ALTER TABLE `notes` ADD KEY `idx_notes_user` (`user_id`)")->execute();
            \DB::query("ALTER TABLE `notes` ADD KEY `idx_notes_public` (`is_public`)")->execute();

            // 外部キー（users へ）
            \DB::query("
                ALTER TABLE `notes`
                ADD CONSTRAINT `fk_notes_user`
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
            ")->execute();
        }

        // tags
        if ( ! \DBUtil::table_exists('tags')) {
            \DBUtil::create_table('tags', array(
                'id'        => array('constraint' => 11, 'type' => 'int', 'auto_increment' => true),
                'name'      => array('constraint' => 100, 'type' => 'varchar', 'null' => false),
                'created_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP')),
                'updated_at'=> array('type' => 'timestamp', 'null' => false, 'default' => \DB::expr('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')),
            ), array('id'), false, 'InnoDB', 'utf8mb4');
            \DB::query("ALTER TABLE `tags` ADD UNIQUE KEY `uniq_tags_name` (`name`)")->execute();
        }

        // note_tags（多対多）
        if ( ! \DBUtil::table_exists('note_tags')) {
            \DBUtil::create_table('note_tags', array(
                'note_id'   => array('constraint' => 11, 'type' => 'int', 'null' => false),
                'tag_id'    => array('constraint' => 11, 'type' => 'int', 'null' => false),
            ), array('note_id', 'tag_id'), false, 'InnoDB', 'utf8mb4');

            \DB::query("ALTER TABLE `note_tags` ADD KEY `idx_notetags_tag` (`tag_id`)")->execute();

            \DB::query("
                ALTER TABLE `note_tags`
                ADD CONSTRAINT `fk_notetags_note`
                FOREIGN KEY (`note_id`) REFERENCES `notes`(`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
            ")->execute();

            \DB::query("
                ALTER TABLE `note_tags`
                ADD CONSTRAINT `fk_notetags_tag`
                FOREIGN KEY (`tag_id`) REFERENCES `tags`(`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
            ")->execute();
        }
    }

    public function down()
    {
        // 依存順に削除（必要なら）
        if (\DBUtil::table_exists('note_tags')) {
            \DB::query("ALTER TABLE `note_tags` DROP FOREIGN KEY `fk_notetags_note`")->execute();
            \DB::query("ALTER TABLE `note_tags` DROP FOREIGN KEY `fk_notetags_tag`")->execute();
            \DBUtil::drop_table('note_tags');
        }
        if (\DBUtil::table_exists('notes')) {
            \DB::query("ALTER TABLE `notes` DROP FOREIGN KEY `fk_notes_user`")->execute();
            \DBUtil::drop_table('notes');
        }
        if (\DBUtil::table_exists('tags')) {
            \DBUtil::drop_table('tags');
        }
        // users は既存運用想定なので drop しない（必要時のみ）
    }
}
