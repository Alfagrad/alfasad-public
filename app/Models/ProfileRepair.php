<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\ProfileRepair
 *
 * @property int $id
 * @property int $profile_id
 * @property int $1c_id
 * @property string $code
 * @property \Carbon\Carbon $date
 * @property string $name
 * @property bool $state
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon $created_at
 * @property-read mixed $repair_label
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair where1cId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereCode($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereDate($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereName($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereProfileId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereState($value)
 * @method static \Illuminate\Database\Query\Builder|\App\ProfileRepair whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Profile $profileId
 */
class ProfileRepair extends Model
{

    protected $guarded = [];

    protected $connection = 'mysql2';

    protected $dates = [
        'created_at',
        'updated_at',
        'date'
    ];

    public function getRepairLabelAttribute()
    {
        if ($this->state == config('constants.repair.inWork')) {
            return 'В работе';
        } elseif ($this->action == config('constants.repair.ready')) {
            return 'новика';
        } elseif ($this->action == config('constants.repair.issued')) {
            return 'скидка';
        } else {
            return '';
        }
    }

    public function profileId()
    {
        return $this->belongsTo('App\Profile', 'profile_id', 'id');
    }
}
