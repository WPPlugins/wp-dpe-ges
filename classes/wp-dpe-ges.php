<?php
defined('ABSPATH') or die('Cheatin&#8217; uh?');

class WPDpeGes {

    public function run() {
        require_once WPDPEGES_PATH . 'classes/Blocks/dpeges.php';
        (new DpeGes)->run();
    }

}