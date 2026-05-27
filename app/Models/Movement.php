<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'product_id', 'type', 'quantity', 'reason', 
        'status', 'created_by', 'approved_by', 'warehouse_id'
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}