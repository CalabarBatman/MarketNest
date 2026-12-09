<?php
/**
 * MarketNest — Site Settings Helper
 * Reads values from the admin_settings table so the admin can change
 * things like the site name from the Settings page without editing code.
 */

require_once __DIR__ . '/db.php';

/**
 * Get one setting value by its key, e.g. getSetting('site_name', 'MarketNest').
 * All settings are loaded once per page request and cached.
 */
function getSetting(string $key, string $default = ''): string {
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        try {
            $rows = db()->query('SELECT setting_key, setting_value FROM admin_settings')->fetchAll();
            foreach ($rows as $row) {
                $settings[$row['setting_key']] = (string)$row['setting_value'];
            }
        } catch (PDOException $e) {
            // If the table is missing, fall back to defaults instead of crashing
        }
    }
    return $settings[$key] ?? $default;
}
