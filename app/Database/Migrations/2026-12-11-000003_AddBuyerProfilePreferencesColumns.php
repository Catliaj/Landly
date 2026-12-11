<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBuyerProfilePreferencesColumns extends Migration
{
    public function up()
    {
        $fields = [
            'phone_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'email',
            ],
            'profile_photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'profile_picture',
            ],
            'preferred_contact' => [
                'type'       => 'ENUM',
                'constraint' => ['in_app_chat', 'phone_call', 'sms'],
                'default'    => 'in_app_chat',
            ],
            'target_municipality' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Nasugbu',
            ],
            'preferred_property_types' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'desired_features' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'budget_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'budget_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'preferred_payment_term' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Installment / In-House Financing',
            ],
            'notify_price_drop' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'notify_new_listings' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'notify_tripping' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'id_verification_status' => [
                'type'       => 'ENUM',
                'constraint' => ['unverified', 'pending', 'verified'],
                'default'    => 'verified',
            ],
            'id_document_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ];

        $toAdd = [];
        foreach ($fields as $name => $definition) {
            if (! $this->db->fieldExists($name, 'users')) {
                $toAdd[$name] = $definition;
            }
        }

        if ($toAdd !== []) {
            $this->forge->addColumn('users', $toAdd);
        }
    }

    public function down()
    {
        $columns = [
            'phone_number',
            'profile_photo',
            'preferred_contact',
            'target_municipality',
            'preferred_property_types',
            'desired_features',
            'budget_min',
            'budget_max',
            'preferred_payment_term',
            'notify_price_drop',
            'notify_new_listings',
            'notify_tripping',
            'id_verification_status',
            'id_document_path',
        ];

        $toDrop = [];
        foreach ($columns as $column) {
            if ($this->db->fieldExists($column, 'users')) {
                $toDrop[] = $column;
            }
        }

        if ($toDrop !== []) {
            $this->forge->dropColumn('users', $toDrop);
        }
    }
}
