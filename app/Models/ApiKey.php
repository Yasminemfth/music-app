<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class ApiKey extends Model
{
    #[Override]
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'key',
    ];
    //proteger la clé pour qu'elle ne soit jamais renvoyer dans le navigateur une fois que c'est copier coller 
    protected $hidden = [
        'key',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}