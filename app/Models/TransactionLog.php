<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{

    use HasFactory;
    protected $fillable = [
        'plan_id', 'user_id', 'txn_id', 'coupon_id', 'payment_gateway', 'payment_id',
        'cart', 'total_amount', 'currency', 'quantity', 'transaction_for', 'payment_details',
        'payment_state', 'payer_payment_method', 'payer_status',
    ];
}
