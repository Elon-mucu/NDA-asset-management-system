<?php
session_start();

// Simple heartbeat to keep session alive
if (isset($_SESSION['user_id'])) {
    // Session already active, just touching it
    $_SESSION['last_activity'] = time();
    echo json_encode(['status' => 'active']);
} else {
    echo json_encode(['status' => 'inactive']);
}
?>
