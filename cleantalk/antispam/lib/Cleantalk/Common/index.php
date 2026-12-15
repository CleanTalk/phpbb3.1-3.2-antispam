<?php

if (!defined('IN_PHPBB')) {
    exit;
}

// The directory lib/Cleantalk/Common is moved to vendor/cleantalk
// It will be needed for exclude the library code from EPV check
// The autoloader (ext/cleantalk/antispam/lib/autoload.php) was changed to load the library code from vendor/cleantalk
