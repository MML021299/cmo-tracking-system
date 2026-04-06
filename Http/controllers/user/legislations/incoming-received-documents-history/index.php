<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$document = $db->query("SELECT subject, office, reference_code_incoming FROM incoming_received_documents WHERE id = :id", [
  'id' => $_GET['id']
])->get();

$history = $db->query("SELECT * FROM incoming_received_documents_history WHERE document_id = :id ORDER BY date_processed DESC", [
  'id' => $_GET['id']
])->get();

view("/user/legislations/incoming-received-documents-history/index.view.php", [
  'history' => $history,
  'subject' => $document[0]['subject'] ?? '',
  'office' => $document[0]['office'] ?? '',
  'reference_code_incoming' => $document[0]['reference_code_incoming'] ?? ''
]);