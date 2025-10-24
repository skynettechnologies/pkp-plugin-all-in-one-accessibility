<?php
/**
 * Auto-inject All in One Accessibility script registration
 */

$themeFile = __DIR__ . '/../../themes/default/DefaultThemePlugin.php';

// Check file exists
if (!file_exists($themeFile)) {
    echo "❌ Theme file not found: $themeFile\n";
    exit(1);
}

// Read the theme plugin file
$contents = file_get_contents($themeFile);
// Prepare the code to insert
$injectCode = <<<PHP
        // ✅ Added by All in One Accessibility plugin
        \$request = Application::get()->getRequest();
        \$this->addScript(
            'aioa',
            \$request->getBaseUrl() . '/plugins/generic/allinoneaccessibility/js/allinoneaccessibility.js',
            ['baseUrl' => '']
        );
PHP;
// Find the init() function closing brace
if (preg_match('/public function init\s*\(\)\s*\{/', $contents, $matches, PREG_OFFSET_CAPTURE)) {
    $pos = strpos($contents, '{', $matches[0][1]) + 1;
    $newContents = substr_replace($contents, $injectCode, $pos, 0);
    file_put_contents($themeFile, $newContents);
    echo "✅ Script injection successful!\n";
} else {
    echo "❌ Could not find init() function in DefaultThemePlugin.php\n";
    exit(1);
}
