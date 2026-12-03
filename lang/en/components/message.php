<?php

return [
    'success' => [
        'created' => ':resource created successfully.',
        'updated' => ':resource updated successfully.',
        'deleted' => ':resource deleted successfully.',
        'saved' => 'Information saved successfully.',
    ],
    'error' => [
        'not_found' => ':resource not found or has been deleted.',
        'concurrency' => 'Data has been updated by another session. Please reload and try again.',
        'validation_failed' => 'Invalid data. Please check again.',
        'create_failed' => 'A system error occurred while creating :resource. Please try again later.',
        'update_failed' => 'A system error occurred while updating :resource. Please try again later.',
        'delete_failed' => 'A system error occurred while deleting :resource. Please try again later.',
        'load_failed' => 'Unable to load :resource.',
    ],
    'warning' => [
        'delete_confirm' => 'Are you sure you want to delete this :resource? This action cannot be undone.',
        'unsaved_changes' => 'You have unsaved changes.',
    ],
    'info' => [
        'no_changes' => 'No data has changed.',
        'loading' => 'Loading data...',
    ],
];
