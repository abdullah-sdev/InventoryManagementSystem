<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::exists()) {
            $this->command?->info('Demo data already present; skipping.');

            return;
        }

        $admin = User::where('email', 'test@example.com')->first();

        $categories = collect([
            'Electronics',
            'Office Supplies',
            'Furniture',
            'Groceries',
            'Apparel',
            'Tools & Hardware',
        ])->map(fn (string $name) => Category::create(['name' => $name]));

        $suppliers = collect([
            ['name' => 'Northwind Traders', 'contact_info' => 'sales@northwind.test | +1 555 0101'],
            ['name' => 'Acme Wholesale', 'contact_info' => 'orders@acme.test | +1 555 0102'],
            ['name' => 'Globex Distribution', 'contact_info' => 'supply@globex.test | +1 555 0103'],
            ['name' => 'Initech Supply Co.', 'contact_info' => 'hello@initech.test | +1 555 0104'],
            ['name' => 'Umbrella Logistics', 'contact_info' => 'contact@umbrella.test | +1 555 0105'],
            ['name' => 'Stark Industrial', 'contact_info' => 'sales@stark.test | +1 555 0106'],
        ])->map(fn (array $data) => Supplier::create($data));

        $catalog = [
            ['name' => 'Wireless Mouse', 'SKU' => 'ELEC-001', 'price' => 24.99, 'category' => 0, 'supplier' => 0, 'quantity' => 120, 'minimum' => 25],
            ['name' => 'Mechanical Keyboard', 'SKU' => 'ELEC-002', 'price' => 79.50, 'category' => 0, 'supplier' => 0, 'quantity' => 45, 'minimum' => 15],
            ['name' => '27" LED Monitor', 'SKU' => 'ELEC-003', 'price' => 219.00, 'category' => 0, 'supplier' => 2, 'quantity' => 18, 'minimum' => 10],
            ['name' => 'USB-C Hub', 'SKU' => 'ELEC-004', 'price' => 34.95, 'category' => 0, 'supplier' => 2, 'quantity' => 8, 'minimum' => 12],
            ['name' => 'Bluetooth Headphones', 'SKU' => 'ELEC-005', 'price' => 89.99, 'category' => 0, 'supplier' => 5, 'quantity' => 60, 'minimum' => 20],
            ['name' => 'HD Webcam', 'SKU' => 'ELEC-006', 'price' => 49.00, 'category' => 0, 'supplier' => 5, 'quantity' => 30, 'minimum' => 10],
            ['name' => 'A4 Copy Paper (500 sheets)', 'SKU' => 'OFF-001', 'price' => 6.25, 'category' => 1, 'supplier' => 1, 'quantity' => 400, 'minimum' => 100],
            ['name' => 'Ballpoint Pens (Box of 50)', 'SKU' => 'OFF-002', 'price' => 12.40, 'category' => 1, 'supplier' => 1, 'quantity' => 75, 'minimum' => 30],
            ['name' => 'Heavy Duty Stapler', 'SKU' => 'OFF-003', 'price' => 18.90, 'category' => 1, 'supplier' => 3, 'quantity' => 22, 'minimum' => 10],
            ['name' => 'Sticky Notes Pack', 'SKU' => 'OFF-004', 'price' => 4.75, 'category' => 1, 'supplier' => 3, 'quantity' => 5, 'minimum' => 20],
            ['name' => 'Desk Organizer', 'SKU' => 'OFF-005', 'price' => 21.00, 'category' => 1, 'supplier' => 1, 'quantity' => 40, 'minimum' => 15],
            ['name' => 'Ergonomic Office Chair', 'SKU' => 'FURN-001', 'price' => 189.00, 'category' => 2, 'supplier' => 2, 'quantity' => 14, 'minimum' => 5],
            ['name' => 'Standing Desk', 'SKU' => 'FURN-002', 'price' => 429.00, 'category' => 2, 'supplier' => 2, 'quantity' => 6, 'minimum' => 4],
            ['name' => 'Filing Cabinet', 'SKU' => 'FURN-003', 'price' => 145.00, 'category' => 2, 'supplier' => 4, 'quantity' => 9, 'minimum' => 5],
            ['name' => '5-Tier Bookshelf', 'SKU' => 'FURN-004', 'price' => 112.50, 'category' => 2, 'supplier' => 4, 'quantity' => 3, 'minimum' => 6],
            ['name' => 'Arabica Coffee Beans 1kg', 'SKU' => 'GROC-001', 'price' => 22.00, 'category' => 3, 'supplier' => 3, 'quantity' => 55, 'minimum' => 20],
            ['name' => 'Green Tea (100 bags)', 'SKU' => 'GROC-002', 'price' => 9.80, 'category' => 3, 'supplier' => 3, 'quantity' => 90, 'minimum' => 25],
            ['name' => 'Bottled Water (24-pack)', 'SKU' => 'GROC-003', 'price' => 7.50, 'category' => 3, 'supplier' => 1, 'quantity' => 150, 'minimum' => 40],
            ['name' => 'Dark Chocolate Bar', 'SKU' => 'GROC-004', 'price' => 3.25, 'category' => 3, 'supplier' => 1, 'quantity' => 12, 'minimum' => 30],
            ['name' => 'Cotton T-Shirt (L)', 'SKU' => 'APRL-001', 'price' => 14.99, 'category' => 4, 'supplier' => 4, 'quantity' => 80, 'minimum' => 25],
            ['name' => 'Hooded Sweatshirt', 'SKU' => 'APRL-002', 'price' => 39.90, 'category' => 4, 'supplier' => 4, 'quantity' => 35, 'minimum' => 15],
            ['name' => 'Safety Vest', 'SKU' => 'APRL-003', 'price' => 11.50, 'category' => 4, 'supplier' => 5, 'quantity' => 50, 'minimum' => 20],
            ['name' => 'Cordless Drill', 'SKU' => 'TOOL-001', 'price' => 129.00, 'category' => 5, 'supplier' => 5, 'quantity' => 16, 'minimum' => 6],
            ['name' => 'Screwdriver Set (32 pieces)', 'SKU' => 'TOOL-002', 'price' => 27.99, 'category' => 5, 'supplier' => 5, 'quantity' => 44, 'minimum' => 15],
            ['name' => 'Measuring Tape 5m', 'SKU' => 'TOOL-003', 'price' => 8.75, 'category' => 5, 'supplier' => 0, 'quantity' => 4, 'minimum' => 12],
        ];

        $products = [];

        foreach ($catalog as $row) {
            $product = Product::create([
                'name' => $row['name'],
                'SKU' => $row['SKU'],
                'price' => $row['price'],
                'category_id' => $categories[$row['category']]->id,
                'supplier_id' => $suppliers[$row['supplier']]->id,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'quantity' => $row['quantity'],
                'minimum_quantity' => $row['minimum'],
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $admin?->id,
                'type' => 'in',
                'quantity' => $row['quantity'],
                'reason' => 'Opening stock',
            ]);

            $products[] = $product;
        }

        $purchaseSpecs = [
            ['supplier' => 0, 'status' => 'received', 'days_ago' => 45, 'items' => [[0, 50], [1, 20]]],
            ['supplier' => 1, 'status' => 'received', 'days_ago' => 40, 'items' => [[6, 200], [7, 40]]],
            ['supplier' => 2, 'status' => 'received', 'days_ago' => 35, 'items' => [[2, 10], [4, 25]]],
            ['supplier' => 3, 'status' => 'received', 'days_ago' => 30, 'items' => [[15, 40], [16, 60]]],
            ['supplier' => 4, 'status' => 'received', 'days_ago' => 25, 'items' => [[19, 60], [20, 20]]],
            ['supplier' => 5, 'status' => 'received', 'days_ago' => 20, 'items' => [[22, 12], [23, 30]]],
            ['supplier' => 1, 'status' => 'received', 'days_ago' => 12, 'items' => [[8, 15], [9, 50]]],
            ['supplier' => 0, 'status' => 'pending', 'days_ago' => 8, 'items' => [[3, 30], [5, 20]]],
            ['supplier' => 2, 'status' => 'pending', 'days_ago' => 5, 'items' => [[11, 5], [12, 3]]],
            ['supplier' => 5, 'status' => 'pending', 'days_ago' => 1, 'items' => [[24, 20]]],
        ];

        foreach ($purchaseSpecs as $spec) {
            $date = now()->subDays($spec['days_ago'])->toDateString();
            $items = [];
            $total = 0;

            foreach ($spec['items'] as [$productIndex, $quantity]) {
                $unitPrice = round($products[$productIndex]->price * 0.6, 2);
                $total += $quantity * $unitPrice;
                $items[] = [
                    'product_id' => $products[$productIndex]->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ];
            }

            $order = PurchaseOrder::create([
                'supplier_id' => $suppliers[$spec['supplier']]->id,
                'status' => $spec['status'],
                'date' => $date,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            if ($spec['status'] === 'received') {
                foreach ($items as $item) {
                    Stock::where('product_id', $item['product_id'])->increment('quantity', $item['quantity']);

                    StockMovement::create([
                        'product_id' => $item['product_id'],
                        'user_id' => $admin?->id,
                        'type' => 'in',
                        'quantity' => $item['quantity'],
                        'reason' => 'Purchase Order #'.$order->id,
                    ]);
                }
            }
        }

        $salesSpecs = [
            ['customer' => 'Acme Corp', 'status' => 'delivered', 'days_ago' => 28, 'items' => [[0, 10], [1, 5]]],
            ['customer' => 'Globex Inc.', 'status' => 'delivered', 'days_ago' => 24, 'items' => [[6, 50], [9, 10]]],
            ['customer' => 'Initech LLC', 'status' => 'delivered', 'days_ago' => 21, 'items' => [[2, 4], [3, 3]]],
            ['customer' => 'Umbrella Health', 'status' => 'delivered', 'days_ago' => 18, 'items' => [[15, 15], [16, 20]]],
            ['customer' => 'Stark Manufacturing', 'status' => 'delivered', 'days_ago' => 14, 'items' => [[22, 6], [23, 10]]],
            ['customer' => 'Wayne Enterprises', 'status' => 'delivered', 'days_ago' => 10, 'items' => [[11, 3], [13, 2]]],
            ['customer' => 'Soylent Foods', 'status' => 'delivered', 'days_ago' => 7, 'items' => [[17, 30], [18, 5]]],
            ['customer' => 'Hooli', 'status' => 'delivered', 'days_ago' => 4, 'items' => [[19, 20], [20, 8]]],
            ['customer' => 'Pied Piper', 'status' => 'pending', 'days_ago' => 2, 'items' => [[4, 6], [5, 4]]],
            ['customer' => 'Vandelay Industries', 'status' => 'pending', 'days_ago' => 2, 'items' => [[0, 15], [1, 8]]],
            ['customer' => 'Wonka Industries', 'status' => 'pending', 'days_ago' => 1, 'items' => [[12, 2], [14, 4]]],
            ['customer' => 'Cyberdyne Systems', 'status' => 'pending', 'days_ago' => 1, 'items' => [[23, 12], [24, 5]]],
        ];

        foreach ($salesSpecs as $spec) {
            $date = now()->subDays($spec['days_ago'])->toDateString();
            $items = [];
            $total = 0;

            foreach ($spec['items'] as [$productIndex, $quantity]) {
                $price = $products[$productIndex]->price;
                $total += $quantity * $price;
                $items[] = [
                    'product_id' => $products[$productIndex]->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $order = SalesOrder::create([
                'customer_name' => $spec['customer'],
                'status' => $spec['status'],
                'date' => $date,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            if ($spec['status'] === 'delivered') {
                foreach ($items as $item) {
                    Stock::where('product_id', $item['product_id'])->decrement('quantity', $item['quantity']);

                    StockMovement::create([
                        'product_id' => $item['product_id'],
                        'user_id' => $admin?->id,
                        'type' => 'out',
                        'quantity' => $item['quantity'],
                        'reason' => 'Sales Order #'.$order->id,
                    ]);
                }
            }
        }

        $this->command?->info(sprintf(
            'Seeded %d categories, %d suppliers, %d products, %d purchase orders, %d sales orders.',
            $categories->count(),
            $suppliers->count(),
            count($products),
            count($purchaseSpecs),
            count($salesSpecs),
        ));
    }
}
