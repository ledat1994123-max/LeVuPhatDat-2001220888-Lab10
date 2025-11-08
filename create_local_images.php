<?php

// Script to create simple colored images locally without internet
$imageDir = 'public/images/news/';

// Colors for each news article
$colors = [
    '1.jpg' => [52, 152, 219],   // Blue for Laravel
    '2.jpg' => [231, 76, 60],    // Red for PHP
    '3.jpg' => [243, 156, 18],   // Orange for MySQL
    '4.jpg' => [46, 204, 113],   // Green for VS Code
    '5.jpg' => [155, 89, 182]    // Purple for GitHub
];

echo "Creating simple colored images...\n";

foreach ($colors as $filename => $color) {
    $filepath = $imageDir . $filename;
    
    // Create a simple 800x400 colored image
    $image = imagecreate(800, 400);
    
    // Allocate colors
    $backgroundColor = imagecolorallocate($image, $color[0], $color[1], $color[2]);
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    // Add some text
    $text = str_replace('.jpg', '', $filename);
    imagestring($image, 5, 350, 190, "News Image $text", $textColor);
    
    // Save as JPEG
    if (imagejpeg($image, $filepath, 90)) {
        echo "✓ Created: $filepath\n";
    } else {
        echo "✗ Failed to create: $filepath\n";
    }
    
    // Clean up memory
    imagedestroy($image);
}

echo "\nAll images have been created successfully!\n";
echo "Now refresh your website to see the images in the news articles.\n";