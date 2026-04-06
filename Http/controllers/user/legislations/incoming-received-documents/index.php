<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$documents = $db->query('SELECT * FROM incoming_received_documents WHERE is_deleted = 0')->get();

view("/user/legislations/incoming-received-documents/index.view.php", [
  'heading' => 'Incoming Received Documents',
  'documents' => $documents,
]);