<?php

// app/Models/SppPayment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SppPayment extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'payment_method_id', 'amount', 'paid_at'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
