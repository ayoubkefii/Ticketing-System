<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and components', 'slug' => 'electronics'],
            ['name' => 'Office Supplies', 'description' => 'Office and stationery items', 'slug' => 'office-supplies'],
            ['name' => 'Furniture', 'description' => 'Office furniture and fixtures', 'slug' => 'furniture'],
            ['name' => 'Software', 'description' => 'Software licenses and subscriptions', 'slug' => 'software'],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create suppliers
        $suppliers = [
            [
                'name' => 'TechCorp Solutions',
                'email' => 'contact@techcorp.com',
                'phone' => '+1-555-0101',
                'address' => '123 Tech Street, Silicon Valley, CA',
                'contact_person' => 'John Tech',
                'status' => true,
            ],
            [
                'name' => 'OfficeMax Pro',
                'email' => 'sales@officemaxpro.com',
                'phone' => '+1-555-0102',
                'address' => '456 Office Ave, Business District, NY',
                'contact_person' => 'Sarah Office',
                'status' => true,
            ],
            [
                'name' => 'Furniture World',
                'email' => 'info@furnitureworld.com',
                'phone' => '+1-555-0103',
                'address' => '789 Furniture Blvd, Design City, TX',
                'contact_person' => 'Mike Design',
                'status' => true,
            ],
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::create($supplierData);
        }

        // Get admin user for created_by field
        $admin = User::where('role', 'admin')->first();

        // Create items
        $items = [
            [
                'name' => 'Laptop Dell XPS 13',
                'description' => 'High-performance laptop with 13-inch display',
                'sku' => 'LAP-DELL-XPS13',
                'category_id' => 1,
                'supplier_id' => 1,
                'quantity' => 25,
                'unit_price' => 1299.99,
                'reorder_level' => 5,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Wireless Mouse Logitech MX Master',
                'description' => 'Premium wireless mouse with precision tracking',
                'sku' => 'MOU-LOG-MXMASTER',
                'category_id' => 1,
                'supplier_id' => 1,
                'quantity' => 50,
                'unit_price' => 79.99,
                'reorder_level' => 10,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Office Chair Ergonomic',
                'description' => 'Comfortable ergonomic office chair',
                'sku' => 'CHA-ERG-OFFICE',
                'category_id' => 3,
                'supplier_id' => 3,
                'quantity' => 15,
                'unit_price' => 299.99,
                'reorder_level' => 3,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Printer HP LaserJet Pro',
                'description' => 'High-speed laser printer for office use',
                'sku' => 'PRI-HP-LASERJET',
                'category_id' => 1,
                'supplier_id' => 1,
                'quantity' => 8,
                'unit_price' => 399.99,
                'reorder_level' => 2,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Notebook Set Premium',
                'description' => 'Set of 5 premium notebooks',
                'sku' => 'NOT-PREMIUM-SET',
                'category_id' => 2,
                'supplier_id' => 2,
                'quantity' => 100,
                'unit_price' => 24.99,
                'reorder_level' => 20,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Microsoft Office 365 License',
                'description' => 'Annual subscription for Office 365',
                'sku' => 'SW-MSO-365-ANNUAL',
                'category_id' => 4,
                'supplier_id' => 1,
                'quantity' => 200,
                'unit_price' => 69.99,
                'reorder_level' => 50,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Desk Lamp LED',
                'description' => 'Modern LED desk lamp with adjustable brightness',
                'sku' => 'LAM-LED-DESK',
                'category_id' => 2,
                'supplier_id' => 2,
                'quantity' => 30,
                'unit_price' => 45.99,
                'reorder_level' => 8,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'name' => 'Standing Desk Adjustable',
                'description' => 'Electric standing desk with memory settings',
                'sku' => 'DES-ADJ-STANDING',
                'category_id' => 3,
                'supplier_id' => 3,
                'quantity' => 12,
                'unit_price' => 599.99,
                'reorder_level' => 2,
                'status' => 'active',
                'created_by' => $admin ? $admin->id : 1,
            ],
        ];

        foreach ($items as $itemData) {
            Item::create($itemData);
        }
    }
}