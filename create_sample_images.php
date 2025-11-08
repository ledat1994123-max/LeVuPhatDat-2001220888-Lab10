<?php

// Script to create sample images for news articles
$imageDir = 'public/images/news/';

// Create sample images using placeholder service
$images = [
    '1.jpg' => 'https://via.placeholder.com/800x400/3498db/ffffff?text=Laravel+11',
    '2.jpg' => 'https://via.placeholder.com/800x400/e74c3c/ffffff?text=PHP+8.3',
    '3.jpg' => 'https://via.placeholder.com/800x400/f39c12/ffffff?text=MySQL+9.0',
    '4.jpg' => 'https://via.placeholder.com/800x400/2ecc71/ffffff?text=VS+Code',
    '5.jpg' => 'https://via.placeholder.com/800x400/9b59b6/ffffff?text=GitHub+AI'
];

echo "Creating sample images for news articles...\n";

foreach ($images as $filename => $url) {
    $filepath = $imageDir . $filename;
    
    // Download image
    $imageData = file_get_contents($url);
    
    if ($imageData !== false) {
        file_put_contents($filepath, $imageData);
        echo "✓ Created: $filepath\n";
    } else {
        echo "✗ Failed to create: $filepath\n";
    }
}

echo "\nAll sample images have been created!\n";
echo "You can now refresh your website to see the images.\n";