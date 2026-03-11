<?php

return [
    'roles' => [
        1 => 'Super Admin',
        2 => 'Employee',
        3 => 'Customer',
        4 => 'Working Partner',
        5 => 'Supplier',
        6 => 'Admin',
    ],

    'modules' => [
        'employee' => [
            'label' => 'Employee Table',
            'icon' => 'bx-user-pin',
            'role' => 2,
            'record_table' => 'emp_salary',
            'record_title' => 'Employee Salary',
            'fields' => [
                ['name' => 'work', 'label' => 'Work (Hours)', 'type' => 'number'],
                ['name' => 'salary', 'label' => 'Salary', 'type' => 'number'],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Pending', 'Paid']],
            ],
            'table_columns' => [
                ['name' => 'work', 'label' => 'Work (Hours)'],
                ['name' => 'salary', 'label' => 'Salary'],
                ['name' => 'date', 'label' => 'Date'],
                ['name' => 'status', 'label' => 'Status'],
            ],
        ],

        'customer' => [
            'label' => 'Customer Table',
            'icon' => 'bx-user',
            'role' => 3,
            'record_table' => 'cust_goods',
            'record_title' => 'Customer Goods',
            'has_images' => true,
            'fields' => [
                ['name' => 'good', 'label' => 'Goods', 'type' => 'text'],
                ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'text'],
                ['name' => 'price', 'label' => 'Price', 'type' => 'number'],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Pending', 'Paid']],
            ],
            'table_columns' => [
                ['name' => 'good', 'label' => 'Goods'],
                ['name' => 'price', 'label' => 'Price'],
                ['name' => 'quantity', 'label' => 'Quantity'],
                ['name' => 'date', 'label' => 'Date'],
                ['name' => 'status', 'label' => 'Status'],
            ],
        ],

        'partner' => [
            'label' => 'Working Partner Table',
            'icon' => 'bx-group',
            'role' => 4,
            'record_table' => 'wp_goods',
            'record_title' => 'Working Partner Goods',
            'has_images' => true,
            'fields' => [
                ['name' => 'good', 'label' => 'Goods', 'type' => 'text'],
                ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'text'],
                ['name' => 'price', 'label' => 'Price', 'type' => 'number'],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Pending', 'Paid']],
            ],
            'table_columns' => [
                ['name' => 'good', 'label' => 'Goods'],
                ['name' => 'price', 'label' => 'Price'],
                ['name' => 'quantity', 'label' => 'Quantity'],
                ['name' => 'date', 'label' => 'Date'],
                ['name' => 'status', 'label' => 'Status'],
            ],
        ],

        'supplier' => [
            'label' => 'Supplier Table',
            'icon' => 'bx-package',
            'role' => 5,
            'record_table' => 'suppliement',
            'record_title' => 'Suppliement',
            'has_images' => true,
            'fields' => [
                ['name' => 'good', 'label' => 'Goods', 'type' => 'text'],
                ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'text'],
                ['name' => 'price', 'label' => 'Price', 'type' => 'number'],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Pending', 'Paid']],
            ],
            'table_columns' => [
                ['name' => 'good', 'label' => 'Goods'],
                ['name' => 'price', 'label' => 'Price'],
                ['name' => 'quantity', 'label' => 'Quantity'],
                ['name' => 'date', 'label' => 'Date'],
                ['name' => 'status', 'label' => 'Status'],
            ],
        ],
    ],
];
