<?php
/* 
*      Robo Gallery     
*      Version: 6.0.1 - 74980
*      By Robosoft
*
*      Contact: https://robogallery.co/ 
*      Created: 2025
*      Licensed under the GPLv3 license - http://www.gnu.org/licenses/gpl-3.0.html
 */

defined('WPINC') || exit;

// the gallery editor only
if (!is_admin()) {
    return;
}

(new \RoboGallery\app\extensions\imageManager\ImageManager())->register();
