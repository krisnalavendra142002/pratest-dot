<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Helpers\Common;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = ['id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'deleted_at', 'deleted_by'];

    /**
     * @var list<string>
     */
    protected $fillable = [];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'gender' => Gender::class,
        ];
    }

    public static function boot(): void
    {
        parent::boot();

        self::creating(function (self $model): void {
            $model->created_by = Auth::check() ? Auth::id() : 0;
        });

        self::updating(function (self $model): void {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        self::deleting(function (self $model): void {
            if (Auth::check()) {
                self::whereId($model->id)->update(['deleted_by' => Auth::id()]);
            }
        });
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        try {
            $id = Crypt::decrypt($value);
        } catch (DecryptException) {
            abort(404);
        }

        return $this->whereId($id)->firstOrFail();
    }

    protected function encryptedId(): Attribute
    {
        return Attribute::make(
            get: fn () => Crypt::encrypt($this->id)
        );
    }

    protected function roleName(): Attribute
    {
        return Attribute::make(
            get: fn () => Common::option('role')[$this->role?->value] ?? __('label.user')
        );
    }

    protected function genderName(): Attribute
    {
        return Attribute::make(
            get: fn () => __('label.'.($this->gender?->value ?? Gender::Male->value))
        );
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => asset('img/avatar-'.($this->gender?->value ?? Gender::Male->value).'.png')
        );
    }
}
