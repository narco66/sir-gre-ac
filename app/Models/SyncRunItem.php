<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyncRunItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sync_run_id',
        'geoserver_source_id',
        'status',
        'started_at',
        'ended_at',
        'fetched',
        'inserted',
        'updated',
        'skipped',
        'deleted',
        'errors_json',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'errors_json' => 'array',
            'fetched' => 'integer',
            'inserted' => 'integer',
            'updated' => 'integer',
            'skipped' => 'integer',
            'deleted' => 'integer',
        ];
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(SyncRun::class, 'sync_run_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(GeoServerSource::class, 'geoserver_source_id');
    }
}
