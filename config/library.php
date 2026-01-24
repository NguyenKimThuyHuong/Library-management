<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Library Configuration
    |--------------------------------------------------------------------------
    |
    | Các cấu hình nghiệp vụ của thư viện
    |
    */

    // Số tiền phạt mỗi ngày trễ hạn (VNĐ)
    'fine_per_day' => env('LIBRARY_FINE_PER_DAY', 5000),

    // Số ngày mượn tối đa
    'max_borrow_days' => env('LIBRARY_MAX_BORROW_DAYS', 14),

    // Số ngày đặt chỗ có hiệu lực
    'reservation_expire_days' => env('LIBRARY_RESERVATION_EXPIRE_DAYS', 14),

    // Số sách tối đa mỗi người dùng có thể mượn
    'max_books_per_user' => 5,

    /*
    |--------------------------------------------------------------------------
    | Pagination Settings
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'default' => 15,
        'books' => 20,
        'readers' => 25,
        'fines' => 10,
        'borrow_history' => 15,
        'search_results' => 12,
    ],
];
