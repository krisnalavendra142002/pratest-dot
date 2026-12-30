<?php

namespace App\Models;

use Database\Factories\ProductCategoryFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class ProductCategory extends Model
{
    /** @use HasFactory<ProductCategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'product_category';

    protected $guarded = ['id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'deleted_at', 'deleted_by'];

    /**
     * @var list<string>
     */
    protected $fillable = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'integer',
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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    protected function encryptedId(): Attribute
    {
        return Attribute::make(
            get: fn () => Crypt::encrypt($this->id)
        );
    }

    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->status === 1)
                ? '<span class="badge bg-label-success">'.e(__('label.active')).'</span>'
                : '<span class="badge bg-label-danger">'.e(__('label.inactive')).'</span>'
        );
    }
}
