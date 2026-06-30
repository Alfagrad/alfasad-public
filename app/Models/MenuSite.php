<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\MenuSite
 *
 * @property int $id
 * @property string $name
 * @property string $link
 * @property int $parent_id
 * @property bool $new_window
 * @property int $pos
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\MenuSite[] $subMenu
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite whereLink($value)
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite whereName($value)
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite whereNewWindow($value)
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite whereParentId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\MenuSite wherePos($value)
 * @mixin \Eloquent
 */
class MenuSite extends Model
{
    protected $table = 'menu_site';

    protected $fillable = ['name', 'link', 'parent_id', 'new_window', 'pos', 'is_active'];

    public function subMenu(): HasMany
    {
        return $this->hasMany(MenuSite::class, 'parent_id');
    }

    public function link(): Attribute
    {
        return Attribute::make(fn(?string $value): string => (!auth()->check() && $this->id == 1) ? '/' : $value);
    }

    public function parentId(): BelongsTo
    {
        return $this->belongsTo(MenuSite::class, 'parent_id');
        //return MenuSite::orderBy('created_at')->get();
    }

    public function parentIdList()
    {
        $empty = new MenuSite;
        $empty->name = 'Нет';
        $empty->id = 0;

        $siteMenu = MenuSite::where('parent_id', 0)->get();
        $siteMenu->push($empty)->sortBy('id');
        $siteMenu->sortByDesc('id');
        return $siteMenu;
    }
}
