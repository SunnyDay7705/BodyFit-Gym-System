<?php
/**
 * Autoloader - loads all classes and helpers automatically
 */

// Load all helper files
foreach (glob(ROOT . 'helpers/*.php') as $helper) {
    require_once $helper;
}

// Load all class files
require_once ROOT . 'classes/Model.php'; // ← add this line
foreach (glob(ROOT . 'classes/*.php') as $class) {
    require_once $class;
}