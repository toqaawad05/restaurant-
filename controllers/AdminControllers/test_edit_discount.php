<?php
// targeted_debug_test.php - Targeted debugging for EditDiscount
include "../connection/config.php";

$discount_id = 9;

echo "=== DETAILED CURRENT STATE CHECK ===\n";

try {
    // Check the current state with detailed field inspection
    $check_stmt = mysqli_prepare($connection, "
        SELECT 
            discount_id,
            discount_code,
            discount_type,
            discount_value,
            discount_percentage,
            Dstart_date,
            Dend_date,
            minimum_order_amount,
            maximum_discount,
            Ddescription,
            usage_limit,
            usage_per_user,
            Dstatus,
            role_id,
            LENGTH(Dstatus) as status_length,
            ASCII(Dstatus) as status_ascii,
            HEX(Dstatus) as status_hex
        FROM Discount 
        WHERE discount_id = ?
    ");
    
    mysqli_stmt_bind_param($check_stmt, "i", $discount_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo "Current record details:\n";
        foreach ($row as $field => $value) {
            echo "$field: " . var_export($value, true) . "\n";
        }
    }
    mysqli_stmt_close($check_stmt);

    echo "\n=== TESTING UPDATE WITH DIFFERENT STATUS ===\n";
    
    // Test 1: Try updating status to 'inactive' (definitely different)
    $test_status = 'inactive';
    
    $stmt = mysqli_prepare($connection, "CALL EditDiscount(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Use current values but change status and one other field
    $discount_code = 'test1';
    $discount_type = 'percentage';
    $discount_value = null;
    $discount_percentage = 30.0; // Changed from 25.0 to 30.0
    $start_date = '2025-06-01 12:00:00';
    $end_date = '2025-12-27 12:00:00';
    $minimum_order_amount = 100.0;
    $maximum_discount = 400.0;
    $description = '30% discount test - updated'; // Changed description too
    $usage_limit = 128;
    $usage_per_user = 1;
    $role_id = 2;
    
    mysqli_stmt_bind_param($stmt, "issddssddsiiis", 
        $discount_id,           
        $discount_code,         
        $discount_type,         
        $discount_value,        
        $discount_percentage,   
        $start_date,            
        $end_date,              
        $minimum_order_amount,  
        $maximum_discount,      
        $description,           
        $usage_limit,           
        $usage_per_user,        
        $test_status,           // Using 'inactive' instead of 'active'
        $role_id                
    );
    
    echo "Attempting to update with status = '$test_status'\n";
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error updating discount: " . mysqli_stmt_error($stmt));
    }
    
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            echo "Stored procedure result: " . print_r($row, true) . "\n";
        }
    }
    mysqli_stmt_close($stmt);
    
    echo "\n=== CHECKING AFTER UPDATE ===\n";
    $check_stmt = mysqli_prepare($connection, "
        SELECT 
            discount_code,
            discount_percentage,
            Dstatus,
            Ddescription,
            LENGTH(Dstatus) as status_length
        FROM Discount 
        WHERE discount_id = ?
    ");
    
    mysqli_stmt_bind_param($check_stmt, "i", $discount_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo "After update:\n";
        foreach ($row as $field => $value) {
            echo "$field: " . var_export($value, true) . "\n";
        }
    }
    mysqli_stmt_close($check_stmt);
    
    echo "\n=== TESTING DIRECT UPDATE ===\n";
    // Test a direct update to see if that works
    $direct_sql = "UPDATE Discount SET Dstatus = 'active', discount_percentage = 35.0 WHERE discount_id = ?";
    $direct_stmt = mysqli_prepare($connection, $direct_sql);
    mysqli_stmt_bind_param($direct_stmt, "i", $discount_id);
    mysqli_stmt_execute($direct_stmt);
    
    $affected = mysqli_affected_rows($connection);
    echo "Direct UPDATE affected rows: $affected\n";
    mysqli_stmt_close($direct_stmt);
    
    // Check the result of direct update
    $check_stmt = mysqli_prepare($connection, "SELECT discount_percentage, Dstatus FROM Discount WHERE discount_id = ?");
    mysqli_stmt_bind_param($check_stmt, "i", $discount_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo "After direct update - discount_percentage: " . $row['discount_percentage'] . ", Dstatus: '" . $row['Dstatus'] . "'\n";
    }
    mysqli_stmt_close($check_stmt);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} catch (mysqli_sql_exception $e) {
    echo "MySQL Error: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";
?>