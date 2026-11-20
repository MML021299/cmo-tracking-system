<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$startDate = trim($_GET['start_date'] ?? '');
$endDate = trim($_GET['end_date'] ?? '');
$dateFilterError = '';

// Validate date format
$validateDate = function ($date) {
    if ($date === '') {
        return true;
    }

    $parsedDate = DateTime::createFromFormat('!Y-m-d', $date);
    $errors = DateTime::getLastErrors();

    return $parsedDate !== false
        && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $parsedDate->format('Y-m-d') === $date;
};

// Validate start date
if (!$validateDate($startDate)) {
    $startDate = '';
    $dateFilterError = 'Invalid start date.';
}

// Validate end date
if (!$validateDate($endDate)) {
    $endDate = '';
    $dateFilterError = 'Invalid end date.';
}

// Ensure start date is not later than end date
if ($startDate !== '' && $endDate !== '' && $startDate > $endDate) {
    $startDate = '';
    $endDate = '';
    $dateFilterError = 'Start date cannot be later than end date.';
}

$documentModules = [
    'incoming_communication' => [
        'label' => 'Incoming Communication',
        'table' => 'communication',
        'date_column' => 'date_created',
    ],
    'executive_orders' => [
        'label' => 'Executive Orders',
        'table' => 'executive_orders',
        'date_column' => 'date_signed',
    ],
    'office_orders' => [
        'label' => 'Office Orders',
        'table' => 'office_orders',
        'date_column' => 'date_signed',
    ],
    'resolutions' => [
        'label' => 'Resolutions',
        'table' => 'resolutions',
        'date_column' => 'date_received',
    ],
    'general' => [
        'label' => 'General',
        'table' => 'general',
        'date_column' => 'date_received',
    ],
    'appropriation' => [
        'label' => 'Appropriation',
        'table' => 'appropriation',
        'date_column' => 'date_received',
    ],
    'tax' => [
        'label' => 'Tax',
        'table' => 'tax',
        'date_column' => 'date_received',
    ],
    'incoming_received_documents' => [
        'label' => 'Incoming Received Documents',
        'table' => 'incoming_received_documents',
        'date_column' => 'date_received',
    ],
    'endorsement_to_sp' => [
        'label' => 'Endorsement To SP',
        'table' => 'endorsement_to_sp',
        'date_column' => 'date_received',
    ],
    'agreements' => [
        'label' => 'Agreements',
        'table' => 'agreements',
        'date_column' => 'date_signed',
    ],
    'outgoing_documents' => [
        'label' => 'Outgoing Documents',
        'table' => 'outgoing_documents',
        'date_column' => 'date',
    ],
];

$processedDocuments = [];

foreach ($documentModules as $key => $module) {
    $table = $module['table'];
    $dateColumn = $module['date_column'];

    $dateExpression = "
        COALESCE(
            STR_TO_DATE(LEFT(TRIM(`{$dateColumn}`), 10), '%Y-%m-%d'),
            STR_TO_DATE(LEFT(TRIM(`{$dateColumn}`), 10), '%m/%d/%Y'),
            STR_TO_DATE(LEFT(TRIM(`{$dateColumn}`), 10), '%m-%d-%Y')
        )
    ";

    $whereConditions = [
        'is_deleted = 0',
        "{$dateExpression} IS NOT NULL",
    ];

    $params = [];

    // Apply the selected start date
    if ($startDate !== '') {
        $whereConditions[] = "{$dateExpression} >= :start_date";
        $params['start_date'] = $startDate;
    }

    // Apply the selected end date
    if ($endDate !== '') {
        $whereConditions[] = "{$dateExpression} <= :end_date";
        $params['end_date'] = $endDate;
    }

    $whereClause = implode(' AND ', $whereConditions);

    $result = $db->query(
        "SELECT COUNT(*) AS total
         FROM `{$table}`
         WHERE {$whereClause}",
        $params
    )->get();

    $processedDocuments[$key] = [
        'label' => $module['label'],
        'count' => (int) ($result[0]['total'] ?? 0),
    ];
}

view("/user/dashboard/index.view.php", [
    'heading' => 'Dashboard',
    'processedDocuments' => $processedDocuments,
    'startDate' => $startDate,
    'endDate' => $endDate,
    'dateFilterError' => $dateFilterError,
]);