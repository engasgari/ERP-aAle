<?php

// routes/api.php یا routes/web.php
Route::get('/warehouses/{warehouse}/available-items', function (Warehouse $warehouse) {
    return response()->json($warehouse->available_items_with_quantity);
});
