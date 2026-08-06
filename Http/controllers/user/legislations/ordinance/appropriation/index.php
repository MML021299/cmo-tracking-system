<?php
// /controllers/ordinance/appropriation/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Helper function to extract sortable value from ordinance number
function getSortableOrdinanceValue($orderNumber)
{
  // Extract series year (S. YYYY) or use '0000' if not found
  preg_match('/S\.\s*(\d{4})/i', $orderNumber, $seriesMatch);
  $seriesYear = $seriesMatch ? $seriesMatch[1] : '0000';

  // Extract ordinance number (digits after NO.)
  preg_match('/NO\.\s*(\d+)/i', $orderNumber, $numberMatch);
  $ordinanceNumber = $numberMatch ? str_pad($numberMatch[1], 4, '0', STR_PAD_LEFT) : '0000';

  return $seriesYear . $ordinanceNumber;
}

// Get all ordinances
$ordinances = $db->query('SELECT * FROM appropriation WHERE is_deleted = 0')->get();

// Sort the ordinances using usort with custom comparison
usort($ordinances, function ($a, $b) {
  // Get sortable values
  $valueA = getSortableOrdinanceValue($a['order_number']);
  $valueB = getSortableOrdinanceValue($b['order_number']);

  // Sort descending (latest series first, then highest ordinance number)
  return strcmp($valueB, $valueA);
});

view("/user/legislations/ordinance/appropriation/index.view.php", [
  'heading' => 'Appropriation Ordinance',
  'ordinances' => $ordinances,
]);