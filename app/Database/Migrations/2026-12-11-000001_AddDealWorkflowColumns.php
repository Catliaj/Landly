<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDealWorkflowColumns extends Migration
{
    public function up()
    {
        // 1. Inquiries deal workflow columns
        if ($this->db->tableExists('inquiries')) {
            $inquiryFields = [];
            if (! $this->db->fieldExists('deal_stage', 'inquiries')) {
                $inquiryFields['deal_stage'] = [
                    'type'       => 'ENUM',
                    'constraint' => ['inquiry', 'tripping', 'reserved', 'sold', 'rejected'],
                    'default'    => 'inquiry',
                    'after'      => 'inquiry_status',
                ];
            }
            if (! $this->db->fieldExists('tripping_datetime', 'inquiries')) {
                $inquiryFields['tripping_datetime'] = [
                    'type' => 'DATETIME',
                    'null' => true,
                ];
            }
            if (! $this->db->fieldExists('tripping_location', 'inquiries')) {
                $inquiryFields['tripping_location'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ];
            }
            if (! $this->db->fieldExists('reservation_fee_amount', 'inquiries')) {
                $inquiryFields['reservation_fee_amount'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'null'       => true,
                ];
            }
            if (! $this->db->fieldExists('earnest_receipt_path', 'inquiries')) {
                $inquiryFields['earnest_receipt_path'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ];
            }
            if ($inquiryFields !== []) {
                $this->forge->addColumn('inquiries', $inquiryFields);
            }
        }

        // 2. Land listings lot lock & reservation fee columns
        if ($this->db->tableExists('land_listings')) {
            $listingFields = [];
            if (! $this->db->fieldExists('reservation_fee', 'land_listings')) {
                $listingFields['reservation_fee'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 25000.00,
                ];
            }
            if (! $this->db->fieldExists('lot_lock_status', 'land_listings')) {
                $listingFields['lot_lock_status'] = [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'reserved'],
                    'default'    => 'active',
                ];
            }
            if (! $this->db->fieldExists('locked_by_buyer_id', 'land_listings')) {
                $listingFields['locked_by_buyer_id'] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ];
            }
            if ($listingFields !== []) {
                $this->forge->addColumn('land_listings', $listingFields);
            }
        }

        // 3. Messages structured card metadata
        if ($this->db->tableExists('messages')) {
            $msgFields = [];
            if (! $this->db->fieldExists('message_type', 'messages')) {
                $msgFields['message_type'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'default'    => 'text',
                ];
            }
            if (! $this->db->fieldExists('metadata_json', 'messages')) {
                $msgFields['metadata_json'] = [
                    'type' => 'TEXT',
                    'null' => true,
                ];
            }
            if ($msgFields !== []) {
                $this->forge->addColumn('messages', $msgFields);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('inquiries')) {
            foreach (['deal_stage', 'tripping_datetime', 'tripping_location', 'reservation_fee_amount', 'earnest_receipt_path'] as $col) {
                if ($this->db->fieldExists($col, 'inquiries')) {
                    $this->forge->dropColumn('inquiries', $col);
                }
            }
        }
        if ($this->db->tableExists('land_listings')) {
            foreach (['reservation_fee', 'lot_lock_status', 'locked_by_buyer_id'] as $col) {
                if ($this->db->fieldExists($col, 'land_listings')) {
                    $this->forge->dropColumn('land_listings', $col);
                }
            }
        }
        if ($this->db->tableExists('messages')) {
            foreach (['message_type', 'metadata_json'] as $col) {
                if ($this->db->fieldExists($col, 'messages')) {
                    $this->forge->dropColumn('messages', $col);
                }
            }
        }
    }
}
