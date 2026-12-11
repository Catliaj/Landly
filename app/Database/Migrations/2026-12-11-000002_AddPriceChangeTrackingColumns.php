<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriceChangeTrackingColumns extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('land_listings')) {
            $fields = [];
            if (! $this->db->fieldExists('previous_price', 'land_listings')) {
                $fields['previous_price'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'null'       => true,
                    'after'      => 'price',
                ];
            }
            if (! $this->db->fieldExists('price_change_percent', 'land_listings')) {
                $fields['price_change_percent'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'null'       => true,
                    'after'      => 'previous_price',
                ];
            }
            if (! $this->db->fieldExists('price_updated_at', 'land_listings')) {
                $fields['price_updated_at'] = [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'price_change_percent',
                ];
            }
            if ($fields !== []) {
                $this->forge->addColumn('land_listings', $fields);
            }
        }

        if ($this->db->tableExists('notifications')) {
            if (! $this->db->fieldExists('title', 'notifications')) {
                $this->forge->addColumn('notifications', [
                    'title' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'after'      => 'notification_type',
                    ],
                ]);
            }

            $this->db->query(
                "ALTER TABLE notifications MODIFY COLUMN notification_type ENUM('message_received','listing_status_changed','inquiry_status_changed','message_read_state_changed','price_drop','price_increase') NOT NULL"
            );
        }
    }

    public function down()
    {
        if ($this->db->tableExists('land_listings')) {
            foreach (['previous_price', 'price_change_percent', 'price_updated_at'] as $col) {
                if ($this->db->fieldExists($col, 'land_listings')) {
                    $this->forge->dropColumn('land_listings', $col);
                }
            }
        }
        if ($this->db->tableExists('notifications') && $this->db->fieldExists('title', 'notifications')) {
            $this->forge->dropColumn('notifications', 'title');
        }
    }
}
