<?php
$dir = new RecursiveDirectoryIterator('c:/xampp/htdocs/company-profile/app/Views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);
foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    // Remove duplicate csrf_field() lines
    $newContent = preg_replace('/(<\?= csrf_field\(\) \?>\s*){2,}/', "<?= csrf_field() ?>\n                ", $content);
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        echo "Fixed $path\n";
    }
}
