<?php
// Execute the 'id' command and capture the output
$output = shell_exec('id');

// Display the output
echo "<pre>$output</pre>";
?>
