<?php

$router->get('/dashboard', '/user/dashboard.php')->only('auth');
// $router->get('/dashboard-admin', '/admin/dashboard.php')->only('auth');
$router->get('/dashboard-admin', '/admin/dashboard.php')->only('admin');

/* Disable for now */
// $router->get('/admin-settings', '/admin/settings/index.php')->only('admin');

/* Disable for now */
// // $router->get('/users-admin', '/admin/users/index.php')->only('auth');
// $router->get('/users', '/admin/users/index.php')->only('admin');
// $router->delete('/users', '/admin/users/destroy.php')->only('admin');
// $router->patch('/users/update', '/admin/users/update.php')->only('admin');
// $router->patch('/users/approve', '/admin/users/approve.php')->only('admin');
// $router->patch('/users/disable', '/admin/users/disable.php')->only('admin');

// Authenticated file server — used by all modules to serve uploaded files safely
$router->get('/files/serve', '/files/serve.php')->only('auth');

$router->get('/communication-admin', '/admin/communication/index.php')->only('admin');
$router->get('/communication-history', '/admin/communication-history/index.php')->only('auth');
$router->get('/communication', '/user/communication/index.php')->only('auth');
$router->post('/communication/create', '/admin/communication/store.php')->only('auth')->only('csrf');
$router->post('/communication/edit-table', '/admin/communication/edit_table.php')->only('auth')->only('csrf');
// $router->patch('/communication/edit', '/admin/communication/edit.php')->only('auth');
$router->post('/communication/edit', '/admin/communication/edit.php')->only('auth')->only('csrf');
$router->post('/communication/edit-direct', '/admin/communication/edit-direct.php')->only('auth')->only('csrf');
$router->post('/communication/delete', '/admin/communication/delete.php')->only('auth')->only('csrf');
$router->post('/communication/restore', '/admin/communication/restore.php')->only('admin')->only('csrf');
$router->post('/communication/update', '/admin/communication/update.php')->only('auth')->only('csrf');
$router->get('/communication/attachments', '/admin/communication/attachments/index.php')->only('auth');
$router->post('/communication/attachments/upload', '/admin/communication/attachments/upload.php')->only('auth')->only('csrf');
$router->post('/communication/attachments/delete', '/admin/communication/attachments/delete.php')->only('auth')->only('csrf');
$router->get('/communication/attachments/count', '/admin/communication/attachments/count.php')->only('auth');
$router->get('/communication/attachments/serve', '/admin/communication/attachments/serve.php')->only('auth');
$router->post('/communication-history/delete', '/admin/communication-history/delete.php')->only('auth')->only('csrf');

$router->get('/executive-orders', '/user/executive-orders/index.php')->only('auth');
$router->post('/executive-order/create', '/user/executive-orders/store.php')->only('auth')->only('csrf');
$router->post('/executive-order/edit', '/user/executive-orders/edit.php')->only('auth')->only('csrf');
$router->post('/executive-order/delete', '/user/executive-orders/delete.php')->only('auth')->only('csrf');
$router->post('/executive-order/restore', '/user/executive-orders/restore.php')->only('admin')->only('csrf');

$router->get('/office-orders', '/user/office-orders/index.php')->only('auth');
$router->post('/office-order/create', '/user/office-orders/store.php')->only('auth')->only('csrf');
$router->post('/office-order/edit', '/user/office-orders/edit.php')->only('auth')->only('csrf');
$router->post('/office-order/delete', '/user/office-orders/delete.php')->only('auth')->only('csrf');
$router->post('/office-order/restore', '/user/office-orders/restore.php')->only('auth')->only('csrf');

$router->get('/outgoing-documents', '/user/outgoing-documents/index.php')->only('auth');
$router->post('/outgoing-document/create', '/user/outgoing-documents/store.php')->only('auth')->only('csrf');
$router->post('/outgoing-document/edit', '/user/outgoing-documents/edit.php')->only('auth')->only('csrf');
$router->post('/outgoing-document/delete', '/user/outgoing-documents/delete.php')->only('auth')->only('csrf');
$router->post('/outgoing-document/restore', '/user/outgoing-documents/restore.php')->only('auth')->only('csrf');

$router->get('/legislations', '/user/legislations/dashboard.php')->only('auth');

$router->get('/resolutions', '/user/legislations/resolutions/index.php')->only('auth');
$router->post('/resolution/create', '/user/legislations/resolutions/store.php')->only('auth')->only('csrf');
$router->post('/resolution/edit', '/user/legislations/resolutions/edit.php')->only('auth')->only('csrf');
$router->post('/resolution/delete', '/user/legislations/resolutions/delete.php')->only('auth')->only('csrf');

$router->get('/incoming-received-documents', '/user/legislations/incoming-received-documents/index.php')->only('auth');
$router->get('/incoming-received-documents-history', '/user/legislations/incoming-received-documents-history/index.php')->only('auth');
$router->post('/incoming-received-document/create', '/user/legislations/incoming-received-documents/store.php')->only('auth')->only('csrf');
$router->post('/incoming-received-document/update', '/user/legislations/incoming-received-documents/update.php')->only('auth')->only('csrf');
$router->post('/incoming-received-document/update-subject', '/user/legislations/incoming-received-documents/update-subject.php')->only('auth')->only('csrf');
$router->post('/incoming-received-document/edit', '/user/legislations/incoming-received-documents/edit.php')->only('auth')->only('csrf');
$router->post('/incoming-received-document/delete', '/user/legislations/incoming-received-documents/delete.php')->only('auth')->only('csrf');

$router->get('/general', '/user/legislations/ordinance/general/index.php')->only('auth');
$router->post('/general/create', '/user/legislations/ordinance/general/store.php')->only('auth')->only('csrf');
$router->post('/general/edit', '/user/legislations/ordinance/general/edit.php')->only('auth')->only('csrf');
$router->post('/general/delete', '/user/legislations/ordinance/general/delete.php')->only('auth')->only('csrf');

$router->get('/appropriation', '/user/legislations/ordinance/appropriation/index.php')->only('auth');
$router->post('/appropriation/create', '/user/legislations/ordinance/appropriation/store.php')->only('auth')->only('csrf');
$router->post('/appropriation/edit', '/user/legislations/ordinance/appropriation/edit.php')->only('auth')->only('csrf');
$router->post('/appropriation/delete', '/user/legislations/ordinance/appropriation/delete.php')->only('auth')->only('csrf');

$router->get('/tax', '/user/legislations/ordinance/tax/index.php')->only('auth');
$router->post('/tax/create', '/user/legislations/ordinance/tax/store.php')->only('auth')->only('csrf');
$router->post('/tax/edit', '/user/legislations/ordinance/tax/edit.php')->only('auth')->only('csrf');
$router->post('/tax/delete', '/user/legislations/ordinance/tax/delete.php')->only('auth')->only('csrf');

$router->get('/agreements', '/user/legislations/agreements/index.php')->only('auth');
$router->post('/agreement/create', '/user/legislations/agreements/store.php')->only('auth')->only('csrf');
$router->post('/agreement/edit', '/user/legislations/agreements/edit.php')->only('auth')->only('csrf');
$router->post('/agreement/delete', '/user/legislations/agreements/delete.php')->only('auth')->only('csrf');
$router->post('/agreement/restore', '/user/legislations/agreements/restore.php')->only('auth')->only('csrf');

$router->get('/endorsement-to-sp', '/user/legislations/endorsement-to-sp/index.php')->only('auth');
$router->post('/endorsement-to-sp/create', '/user/legislations/endorsement-to-sp/store.php')->only('auth')->only('csrf');
$router->post('/endorsement-to-sp/edit', '/user/legislations/endorsement-to-sp/edit.php')->only('auth')->only('csrf');
$router->post('/endorsement-to-sp/delete', '/user/legislations/endorsement-to-sp/delete.php')->only('auth')->only('csrf');
$router->post('/endorsement-to-sp/restore', '/user/legislations/endorsement-to-sp/restore.php')->only('auth')->only('csrf');

$router->get('/register', '/registration/create.php')->only('guest');
$router->post('/register', '/registration/store.php')->only('guest')->only('csrf');

// $router->get('/login', '/session/create.php')->only('guest'); // old login
$router->get('/', '/index.php')->only('guest');
$router->post('/session', '/session/store.php')->only('guest')->only('csrf');
$router->delete('/session', '/session/destroy.php')->only('auth')->only('csrf');