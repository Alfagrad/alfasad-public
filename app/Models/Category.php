<?php

namespace App\Models;

use App\Models\Mutators\Category\ChildsMutator;
use App\Models\Mutators\Category\ParentMutator;
use App\Models\Traits\Hide;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * App\Category
 *
 * @property int $id
 * @property int $parent_id
 * @property int $order
 * @property string $name
 * @property string $slug
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereName($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereOrder($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereParentId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereSlug($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property int $1c_id
 * @property int $parent_1c_id
 * @property bool $level
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Item[] $items
 * @property-read \App\Category $parentCategory
 * @property-read \App\Category $parentId
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Category[] $subCategory
 * @method static \Illuminate\Database\Query\Builder|\App\Category where1cId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereLevel($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Category whereParent1cId($value)
 */
class Category extends Model
{

    use Hide;

    protected $guarded = [];

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';

    //    protected $appends = array('sort_id');

    protected $fillable = ['uuid', 'id_1c', 'parent_uuid', 'is_hide', 'parent_id_1c', 'name', 'default_sort', 'image', 'image_sm'];

    protected $casts = [
        'is_hide' => 'boolean'
    ];

    private $breadcrumbs;

    public function childs(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_uuid', 'uuid')->notHidden()->orderBy('default_sort');
        // return $this->hasMany(Category::class, 'parent_uuid', 'uuid')->orderBy('default_sort');
    }

    public function childs_available(): HasMany
    {
        return $this->childs()->orderBy('default_sort')->notHidden();
    }

    public function childrenWithItems(): HasMany
    {
        return $this
            ->childs()
            ->where(fn ($query) => $query
                ->whereHas('items', fn ($query) => $query->available())
                ->orWhereHas('childs.items', fn ($query) => $query->available()));
    }

    public function descendants(): HasMany
    {
        return $this->childs()->orderBy('default_sort')->with('descendants');
    }

    public function items(): HasMany
    {
        return $this
            ->hasMany(Item::class, 'category_uuid', 'uuid')
            ->with([
                'attributes',
                'amounts',
                'category',
                'discounts',
                'discounts.conditions',
                'discounts.values',
                'guides',
                'prices',
            ]);
    }

    public function items_for_price(): HasMany
    {
        return $this->items()->availableForPrice()->orderBy('name');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_uuid', 'uuid');
    }

    public function parents(): BelongsTo
    {
        return $this->parent()->with('parents');
    }

    public function parentId()
    {
        return $this->belongsTo('App\Models\Category', 'parent_uuid', 'uuid');
    }
    public function parent1cId()
    {
        return $this->belongsTo('App\Models\Category', 'parent_uuid', 'uuid');
        //return Category::get();

    }

    public function isSpare(): Attribute
    {
        return Attribute::make(
            fn(): bool => (new ParentMutator($this))->isSpare()
        );
    }

    public function parentMutator(): Attribute
    {
        return Attribute::make(
            fn(): ParentMutator => (new ParentMutator($this))
        );
    }

    public function imageSm(): Attribute
    {
        return Attribute::make(fn(?string $value): string => Storage::disk('ut_1c8')->url(path()->categories($value ?? '')));
    }

    public function getBreadcrumbs($category)
    {
        $this->breadcrumbs[] = ['id' => $category->id_1c, 'name' => $category->name];
        $this->checkParent($category->parent_uuid);

        return $this->breadcrumbs;
    }

    public function flattenChilds(?Collection $categories = null, bool $onlyWithItems = false): Collection
    {
        $categories ??= collect([$this]);

        $parentUuids = $categories->pluck('uuid');
        $allChildren = collect();

        while ($parentUuids->isNotEmpty()) {
            $children = Category::query()
                ->notHidden()
                ->when($onlyWithItems, fn($query) => $query->whereHas('items', fn($query) => $query->available()))
                ->whereIn('parent_uuid', $parentUuids)
                ->orderBy('default_sort')
                ->get();

            if ($children->isEmpty()) {
                break;
            }

            $allChildren = $allChildren->merge($children);
            $parentUuids = $children->pluck('uuid');
        }

        $childrenByParent = $allChildren->groupBy('parent_uuid');

        $result = collect();
        $stack = collect($categories->reverse()->all());

        while ($stack->isNotEmpty()) {
            $category = $stack->pop();
            $result->push($category);

            if ($childrenByParent->has($category->uuid)) {
                foreach ($childrenByParent[$category->uuid]->reverse() as $child) {
                    $stack->push($child);
                }
            }
        }

        return $result;
    }

    public function flatChilds(): Attribute
    {
        return Attribute::make(
            fn(): ChildsMutator => new ChildsMutator($this)
        );
    }

    public function checkParent($parent_uuid)
    {
        if ($parent_uuid != 0) {

            $category = self::where('id_1c', $parent_uuid)->first();

            if ($category) {
                array_unshift($this->breadcrumbs, ['id' => $category->id_1c, 'name' => $category->name]);
                $this->checkParent($category->parent_uuid);
            }
        }
    }

    public function scopeWithChilds(Builder $query): Builder | self
    {
        $key = 'childs.childs.childs';
        return $this->exists ? $this->load($key) : $query->with($key);
    }

    public function scopeWithChildren(Builder $query, bool $onlyWithItems = false): Builder|self
    {
        $keys = ['childs.childs.childs'];

        if ($onlyWithItems) {
            $keys[] = 'childrenWithItems.childrenWithItems.childrenWithItems';
        }

        return $this->exists ? $this->load($keys) : $query->with($keys);
    }

    public function scopeRoot(Builder $builder): Builder
    {
        return $builder->whereNull('parent_uuid');
    }

    public function scopeAvailable(Builder $builder): Builder
    {
        return $builder->where(
            fn($builder) => $builder
                ->whereDoesntHave('parents')
                ->orWhereHas('parents', fn(Builder $builder): Builder => $builder->where('is_hide', 0)->orWhereNull('is_hide'))
        );
    }
}
