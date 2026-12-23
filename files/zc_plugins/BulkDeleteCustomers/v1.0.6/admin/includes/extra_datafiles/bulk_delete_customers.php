<?php
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
if (!defined('FILENAME_BULK_DELETE_CUSTOMERS')) {
    define('FILENAME_BULK_DELETE_CUSTOMERS', 'bulk_delete_customers');
}

// Customer names and email tags need punctuation. Restrict this rule to the
// filter page. The query builder escapes LIKE metacharacters and SQL separately.
if (isset($_GET['q']) && is_string($_GET['q']) && class_exists('AdminRequestSanitizer')) {
    AdminRequestSanitizer::getInstance()->addComplexSanitization([
        'q' => [
            'pages' => [FILENAME_BULK_DELETE_CUSTOMERS],
            'method' => 'get',
            'sanitizerType' => 'WORDS_AND_SYMBOLS_REGEX',
        ],
    ]);
}
