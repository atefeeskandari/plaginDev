<?php
/*
* Plugin Name: Radman Advertise Plugin
* Description: This plugin show fixed banner in the website
* Plugin Author: Atefe Eskandari
*/

define('RADMAN_IMAGES_URL' , plugin_dir_url( __FILE__ ).'assets/images/');

function radman_show_banner(){
$banner_url  = RADMAN_IMAGES_URL.'asiatech-advertise.gif';
$banner_link = 'http://atefeheskandari.ir/';
?>
<style>
   .banner-advertise{
    display: block;
    position: fixed;
    bottom: 10px;
    left: 10px;
    z-index: 9;
    box-shadow: 0px 3px 6px #00000054;
   }

</style>
<a href="<?php echo $banner_link ?>" class= "banner-advertise" target="_blank">
    <img src="<?php echo $banner_url ?>" alt="advertise">
</a>

<?php

}

add_action('wp_footer' , 'radman_show_banner');