<?php

return [
    'max_image_size' => 2, //2 mb
    'max_scorm_file_size' => 1250, //1.25 GB
    'image_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
    'no_data_image' => 'storage/placeholder.svg',
    'pagination_limit' => '20',
    'schedule_learners_limit' => 100,
    'course_enroll_search_limit' => 20,
    'document_max_size' => 10, //10 mb
    'all_scheduled_document_max_size' => 100, //100 mb
    'all_resources_document_max_size' => 100, //100 mb
    'all_documents_max_size' => 100, //100 mb
    'best_attempt_final' => 1,
    'first_attempt_final' => 0,

    // Microsoft Graph API credentials (set in .env)
    'MS_CLIENT_ID' => env('MS_CLIENT_ID'),
    'MS_CLIENT_SECRET' => env('MS_CLIENT_SECRET'),
    'MS_REDIRECT_URI' => env('MS_REDIRECT_URI'),
];
