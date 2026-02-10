<?php

use App\Models\Topic;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('topic.{topicId}', function ($user, $topicId) {
    return Topic::where('id', $topicId)->exists();
});

Broadcast::channel('online', function ($user = null) {
    // Guest users allowed
    return [
        'id' => request()->ip(),
    ];
});
