<?php
// Function to generate a random receipt code
function generateReceiptCode() {
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $receiptCode = '';

    // Generate 5 random letters
    for ($i = 0; $i < 5; $i++) {
        $receiptCode .= $letters[rand(0, strlen($letters) - 1)];
    }

    // Append a random number between 0 and 9
    $receiptCode .= rand(0, 9);

    return $receiptCode;
}

// Generate the receipt code
$receiptCode = generateReceiptCode();

// Print the receipt code to a file
$filename = '/tmp/receipt.txt'; // Temporary file to store the receipt
file_put_contents($filename, "Your generated receipt code is: " . $receiptCode);

// Command to print the file (Unix-like systems)
$command = "lp " . escapeshellarg($filename);
exec($command);

// Output the receipt code for confirmation
echo "Your generated receipt code is: " . $receiptCode;
?>
