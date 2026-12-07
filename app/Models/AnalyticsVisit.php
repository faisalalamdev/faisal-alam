<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['session_key', 'visitor_key', 'entry_path', 'referrer_host', 'browser', 'os', 'device', 'country', 'page_views', 'started_at', 'last_seen_at'])]
class AnalyticsVisit extends Model
{
    public $timestamps = false;

    /**
     * Minutes of inactivity after which a new visit starts.
     */
    public const TIMEOUT_MINUTES = 30;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page_views' => 'integer',
            'started_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(AnalyticsPageView::class, 'visit_id');
    }
}
