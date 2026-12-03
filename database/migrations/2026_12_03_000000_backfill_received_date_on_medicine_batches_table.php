<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * received_date was created with default(now()), which the database stores as
     * the fixed date the table was migrated. Batches used to be saved without a
     * received_date, so they all got that date instead of the day they were added.
     * Only rows still holding that default are corrected.
     *
     * @return void
     */
    public function up()
    {
        $column = DB::selectOne(
            "SELECT COLUMN_DEFAULT AS default_value
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'medicine_batches'
               AND COLUMN_NAME = 'received_date'"
        );

        // MariaDB wraps the default in quotes, MySQL does not
        $default = substr(trim((string) ($column->default_value ?? ''), "'"), 0, 10);

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $default)) {
            return;
        }

        DB::table('medicine_batches')
            ->whereDate('received_date', $default)
            ->whereNotNull('created_at')
            ->update(['received_date' => DB::raw('DATE(created_at)')]);
    }

    /**
     * The previous dates were incorrect, so there is nothing to restore.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
