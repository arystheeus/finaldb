<?php
// ========================= GLOBAL MONETARY METRICS =========================
$moneyQuery = "SELECT SUM(amount) AS total_money, MAX(amount) AS highest_donation, AVG(amount) AS average_donation FROM monetary_donations";
$moneyResult = $conn->query($moneyQuery);
$money = $moneyResult ? ($moneyResult->fetch_assoc() ?? []) : [];

// ========================= TOP DONOR =========================
$topDonorQuery = "SELECT first_name, last_name, SUM(amount) AS total_donation FROM monetary_donations GROUP BY first_name, last_name ORDER BY total_donation DESC LIMIT 1";
$topDonorResult = $conn->query($topDonorQuery);
$topDonor = $topDonorResult ? ($topDonorResult->fetch_assoc() ?? []) : [];

// ========================= STRUCT INITIALIZATION =========================
$drives = ['education', 'feed', 'disaster'];
$categoriesList = ['Clothes', 'Food', 'Footwear', 'Learning Materials', 'Others'];

$driveStats = [];
foreach ($drives as $drive) {
    $driveStats[$drive] = [
        'money_count'  => 0,
        'money_total'  => 0,
        'money_avg'    => 0,
        'item_count'   => 0,
        'categories'   => array_fill_keys($categoriesList, 0)
    ];
}
$globalCategories = array_fill_keys($categoriesList, 0);

// ========================= AGGREGATE MONETARY PER DRIVE =========================
$monDriveQuery = "SELECT drive, amount FROM monetary_donations";
$monDriveResult = $conn->query($monDriveQuery);
if ($monDriveResult) {
    while ($row = $monDriveResult->fetch_assoc()) {
        // Clean up hidden characters, line breaks, and spaces from phpMyAdmin
        $rawDrive = preg_replace('/[^a-z0-9]/', '', strtolower(trim($row['drive'])));
        
        $driveKey = '';
        if (strpos($rawDrive, 'edu') !== false) {
            $driveKey = 'education';
        } elseif (strpos($rawDrive, 'feed') !== false) {
            $driveKey = 'feed';
        } elseif (strpos($rawDrive, 'disaster') !== false || strpos($rawDrive, 'respons') !== false) {
            $driveKey = 'disaster';
        }

        if (!empty($driveKey) && isset($driveStats[$driveKey])) {
            $driveStats[$driveKey]['money_count']++;
            $driveStats[$driveKey]['money_total'] += (float)$row['amount'];
        }
    }
}

// Calculate accurate drive averages
foreach ($drives as $drive) {
    if ($driveStats[$drive]['money_count'] > 0) {
        $driveStats[$drive]['money_avg'] = $driveStats[$drive]['money_total'] / $driveStats[$drive]['money_count'];
    }
}

// ========================= AGGREGATE ITEMS PER DRIVE + CATEGORY =========================
$itemDriveQuery = "SELECT drive, item_name, quantity FROM item_donations";
$itemDriveResult = $conn->query($itemDriveQuery);
if ($itemDriveResult) {
    while ($row = $itemDriveResult->fetch_assoc()) {
        // Clean drive strings completely
        $rawDrive = preg_replace('/[^a-z0-9]/', '', strtolower(trim($row['drive'])));
        $rawItemName = strtolower(trim($row['item_name']));
        $quantity = (int)$row['quantity'];

        $driveKey = '';
        if (strpos($rawDrive, 'edu') !== false) {
            $driveKey = 'education';
        } elseif (strpos($rawDrive, 'feed') !== false) {
            $driveKey = 'feed';
        } elseif (strpos($rawDrive, 'disaster') !== false || strpos($rawDrive, 'respons') !== false) {
            $driveKey = 'disaster';
        }

        // Broad Category Normalization Mapping
        $normCategory = 'Others'; // Default fallback intercepts dropped rows
        if (strpos($rawItemName, 'learn') !== false || strpos($rawItemName, 'material') !== false || strpos($rawItemName, 'book') !== false || strpos($rawItemName, 'pencil') !== false || strpos($rawItemName, 'pen') !== false || strpos($rawItemName, 'notebook') !== false) {
            $normCategory = 'Learning Materials';
        } elseif (strpos($rawItemName, 'cloth') !== false || strpos($rawItemName, 'wear') !== false || strpos($rawItemName, 'shirt') !== false || strpos($rawItemName, 'pant') !== false || strpos($rawItemName, 'short') !== false) {
            $normCategory = 'Clothes';
        } elseif (strpos($rawItemName, 'food') !== false || strpos($rawItemName, 'feed') !== false || strpos($rawItemName, 'rice') !== false || strpos($rawItemName, 'can') !== false || strpos($rawItemName, 'noodle') !== false || strpos($rawItemName, 'biscuit') !== false) {
            $normCategory = 'Food';
        } elseif (strpos($rawItemName, 'foot') !== false || strpos($rawItemName, 'shoe') !== false || strpos($rawItemName, 'slipper') !== false || strpos($rawItemName, 'sandal') !== false) {
            $normCategory = 'Footwear';
        }

        // Accumulate data structures cleanly without exception drops
        $globalCategories[$normCategory] += $quantity;
        if (!empty($driveKey) && isset($driveStats[$driveKey])) {
            $driveStats[$driveKey]['item_count'] += $quantity;
            $driveStats[$driveKey]['categories'][$normCategory] += $quantity;
        }
    }
}

// Global Category Sorting
arsort($globalCategories);
$topCategoryName = key($globalCategories);
$topCategory = [
    'category'    => $topCategoryName ?? 'N/A',
    'total_items' => $topCategoryName ? $globalCategories[$topCategoryName] : 0
];
?>