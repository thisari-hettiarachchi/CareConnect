<?php
if (!empty($success_msg)) {
    foreach ($success_msg as $msg) {
        echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'","", "success");</script>';
    }
}

if (!empty($warning_msg)) {
    foreach ($warning_msg as $msg) {
        echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'","", "warning");</script>';
    }
}

if (!empty($info_msg)) {
    foreach ($info_msg as $msg) {
        echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'","", "info");</script>';
    }
}

if (!empty($error_msg)) {
    foreach ($error_msg as $msg) {
        echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'","", "error");</script>';
    }
}
?>