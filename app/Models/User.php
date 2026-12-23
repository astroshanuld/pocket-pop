<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable=['name','username','email','password','default_currency','theme','ui_locale','report_locale'];
    protected $hidden=['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed']; }
    public static function normalizeUsername(mixed $value): mixed
    {
        return is_string($value) ? strtolower(trim($value)) : $value;
    }
    public static function usernameRules(?self $user = null): array
    {
        $unique = \Illuminate\Validation\Rule::unique('users','username');
        if ($user) $unique->ignore($user);
        return ['nullable','string','min:3','max:32','regex:/^[a-z0-9][a-z0-9._-]*$/D',$unique];
    }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function recurringBills() { return $this->hasMany(RecurringBill::class); }
    public function billOccurrences() { return $this->hasMany(BillOccurrence::class); }
    public function monthlyPlans() { return $this->hasMany(MonthlyPlan::class); }
}
