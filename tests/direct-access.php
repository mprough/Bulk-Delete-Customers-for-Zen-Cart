<?php
// Run as a separate process. Exiting at the entry guard is the expected result.
if (($argv[1] ?? '') === 'false') {
    define('IS_ADMIN_FLAG', false);
}
require dirname(__DIR__) . '/files/zc_plugins/BulkDeleteCustomers/v1.0.6/admin/bulk_delete_customers.php';
throw new RuntimeException('Admin entry point returned without an admin context');
