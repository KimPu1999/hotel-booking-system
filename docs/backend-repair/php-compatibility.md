# PHP Compatibility

PHP 8.5.6 and Laravel 11.44.7 are installed. Composer update within the existing `^11.0` constraint made no lockfile change. The vendor warning is retained in server logs, while `public/index.php` prevents it from corrupting JSON responses. A future supported Laravel patch or PHP 8.4 runtime should remove the vendor deprecation itself; no vendor file was edited.
