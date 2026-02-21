<?php
echo "<h2>Files in current directory:</h2>";
$files = scandir(__DIR__);
echo "<ul>";
foreach($files as $file) {
    if($file != "." && $file != "..") {
        echo "<li><a href='$file'>$file</a></li>";
    }
}
echo "</ul>";
?>