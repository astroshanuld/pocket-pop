<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonthlyPlan extends Model {
    protected $dateFormat="Y-m-d H:i:s";
    protected $fillable=['month','idr_per_myr','budget_myr','planned_income_myr'];
    protected function casts(): array { return ['idr_per_myr'=>'decimal:4','budget_myr'=>'decimal:2','planned_income_myr'=>'decimal:2']; }
}
