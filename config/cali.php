<?php

return [
    // true = pesanan hanya bisa dibuat setelah scan QR meja. Ubah ke false di .env untuk mode bebas (testing).
    'require_table' => (bool) env('REQUIRE_TABLE_QR', true),
];
