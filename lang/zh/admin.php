<?php

return [
    // Components
    'actions' => require_once __DIR__.'/components/actions.php',
    'cards' => require_once __DIR__.'/components/cards.php',
    'errors' => require_once __DIR__.'/components/errors.php',
    'input' => require_once __DIR__.'/components/input.php',
    'layout' => require_once __DIR__.'/components/layout.php',
    'messages' => require_once __DIR__.'/components/messages.php',
    'notifications' => require_once __DIR__.'/components/notifications.php',
    'overlay' => require_once __DIR__.'/components/overlay.php',
    'pageHeader' => require_once __DIR__.'/components/pageHeader.php',
    'stats' => require_once __DIR__.'/components/stats.php',
    'validation' => require_once __DIR__.'/components/validation.php',
    // Pages
    'dashboard' => require_once __DIR__.'/pages/dashboard.php',
    'templeEvent' => require_once __DIR__.'/pages/templeEvent.php',
    'templeEventCategory' => require_once __DIR__.'/pages/templeEventCategory.php',
    'dharmaVoiceCategory' => require_once __DIR__.'/pages/dharmaVoiceCategory.php',
    'templeScriptureCategory' => require_once __DIR__.'/pages/templeScriptureCategory.php',
];
