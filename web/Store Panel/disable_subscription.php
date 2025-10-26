<?php
// Script to disable subscription model in Firebase
// Run this script once to disable subscription requirements

require_once 'vendor/autoload.php';

use Google\Cloud\Firestore\FirestoreClient;

// Initialize Firestore
$firestore = new FirestoreClient([
    'projectId' => env('FIREBASE_PROJECT_ID'),
    'keyFilePath' => env('FIREBASE_CREDENTIALS')
]);

try {
    // Update vendor settings
    $vendorSettings = $firestore->collection('settings')->document('vendor');
    $vendorSettings->set([
        'subscription_model' => false,
        'commission_model' => false
    ], ['merge' => true]);
    
    echo "Vendor settings updated successfully!\n";
    
    // Update global settings
    $globalSettings = $firestore->collection('settings')->document('globalSettings');
    $globalSettings->set([
        'subscription_model' => false,
        'commission_model' => false
    ], ['merge' => true]);
    
    echo "Global settings updated successfully!\n";
    echo "Subscription model has been disabled.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 