<?php

return [
    // Tax percentage applied to invoices (e.g. 11 for PPN 11%).
    'tax_percent' => (float) env('BILLING_TAX_PERCENT', 0),

    // Prefix for generated invoice numbers, e.g. INV-202607-0001.
    'invoice_prefix' => env('BILLING_INVOICE_PREFIX', 'INV'),
    'payment_prefix' => env('BILLING_PAYMENT_PREFIX', 'PAY'),
    'customer_prefix' => env('BILLING_CUSTOMER_PREFIX', 'CST'),

    // How many days before the due date an invoice is generated.
    'generate_days_before' => (int) env('BILLING_GENERATE_DAYS_BEFORE', 5),

    // Grace period (days) after due date before a customer is auto-isolated.
    'grace_days' => (int) env('BILLING_GRACE_DAYS', 3),

    // Authentication token lifetime in minutes (0 = never expire).
    'token_ttl' => (int) env('TOKEN_TTL', 0),
];
