<?php

/**
 * A cancelled, refunded or deleted order gives its registry quantities back,
 * once, and counts again if it returns to a paid status.
 *
 * Run: php tests/purchase-reversal-check.php
 */

declare(strict_types=1);

namespace {
    define('ABSPATH', __DIR__);
    $GLOBALS['meta'] = [];
    function absint($v): int { return abs((int) $v); }
    function add_action(...$a): void {}
    function do_action(...$a): void {}
    function get_post_meta(int $id, string $k, bool $s) { return $GLOBALS['meta'][$id][$k] ?? ''; }
    function update_post_meta(int $id, string $k, $v): void { $GLOBALS['meta'][$id][$k] = $v; }
    function wc_get_order(int $id) { return $GLOBALS['order']; }
    class WC_Order_Item_Product {
        public function get_meta(string $k) { return '7'; }
        public function get_product_id(): int { return 42; }
        public function get_quantity(): int { return 2; }
    }
    class WC_Order {
        private array $m = [];
        public function get_items(): array { return [new WC_Order_Item_Product()]; }
        public function get_meta(string $k) { return $this->m[$k] ?? ''; }
        public function update_meta_data(string $k, $v): void { $this->m[$k] = $v; }
        public function delete_meta_data(string $k): void { unset($this->m[$k]); }
        public function save(): void {}
    }
    require __DIR__ . '/../src/Contract/HasHooks.php';
    require __DIR__ . '/../src/Service/PurchaseTracker.php';
}

namespace Registry\Tests {
    $fails = 0;
    $ok = static function (bool $c, string $l) use (&$fails): void {
        echo ($c ? '  ok   ' : '  FAIL ') . $l . "\n";
        $fails += $c ? 0 : 1;
    };
    $t = new \Registry\Service\PurchaseTracker();
    $GLOBALS['order'] = new \WC_Order();

    $t->uncountOrder(1);
    $ok($t->purchased(7) === [], 'an order never counted takes nothing away');
    $t->countOrder(1);
    $t->countOrder(1);
    $ok($t->purchased(7) === [42 => 2], 'a paid order counts once');
    $t->uncountOrder(1);
    $t->uncountOrder(1);
    $ok($t->purchased(7) === [42 => 0], 'a cancelled order gives its quantity back once');
    $t->countOrder(1);
    $ok($t->purchased(7) === [42 => 2], 'an order back in a paid status counts again');

    exit($fails > 0 ? 1 : 0);
}
