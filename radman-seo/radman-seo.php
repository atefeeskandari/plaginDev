<?php
/**
 * Plugin Name: Radman seo
 * Plugin URI: https://wordpress.org/plugins/
 * Description: اولین <strong>افزونه</strong> من در دوره آموزشی افزونه نویسی وردپرس
 *  Version:1.0.0
 * Requires at least: 5.1
 * Requires PHP: 7.4
 * Author: atefe eskandari
 * Author URI: https://atefeheskandari.ir/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

 /*
this plugin is free seo
Copyright (C) 2024  atefe eskandari of author

This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, see
*/

define('RADMAN_SEO_IMG_URL', plugin_dir_url( __FILE__).'assets/img/')
define('RADMAN_SEO_CSS_URL', plugin_dir_url( __FILE__).'assets/css/')
define('RADMAN_SEO_JS_URL', plugin_dir_url( __FILE__).'assets/js/')

include(plugin_dir_path( (__FILE__) . 'libs/notificator.php' ));

wp-die(
  'plugin_dir_path()=>'  . plugin_dir_path( __FILE__ ). includes/Libs/jalali.php .'<br>'.
  'plugins_url() =>' . plugins_url( '', __FILE__ ).'<br>'.
  'plugin_dir_url() =>' . plugin_dir_url( __FILE__ ).'<br>'.
  'content_url() =>' . content_url('admin-ajax.php' ).'<br>'.
  'admin_url() =>' . admin_url( ).'<br>'.
  'home_url() =>' . home_url( ).'<br>'.
)


/////active
function radman_seo_activation(){
  $logFilePath = plugin_dir_path( __FILE__ ). 'log.txt';
  file_put_contents($logFilePath,date('Y-m-d H:i:s') . ': plugin Active!' . PHP_EOL, FILE_APPEND)

}
register_activation_hook( __FILE__ , 'radman_seo_activation');


register_activation_hook( __FILE__, function(){

  $logFilePath = plugin_dir_path( __FILE__ ). 'log.txt';
  file_put_contents($logFilePath,date('Y-m-d H:i:s') . ': plugin Active!' . PHP_EOL, FILE_APPEND)

})


function radman_seo_activation(){

$php = '8.1';
$wp = '6.4';

global $wp_version;

if(version_compare($wp_version, $wp, '<')){

  wp_die(sprintf('Yuo must have athleast wprdpress version %s , Your current wordpress version is %s' , $wp , $wp_version));
}

if(version_compare(PHP_VERSION_ID, $php, '<')){

  wp_die(sprintf('Yuo must have athleast php version %s', $php));
}

add_option('radman_seo_author', 'atefe eskandari');

  $logFilePath = plugin_dir_path( __FILE__ ). 'log.txt';
  file_put_contents($logFilePath,date('Y-m-d H:i:s') . ': plugin Active!' . PHP_EOL, FILE_APPEND)

  notificator_send_message( 'Plugin Radman Seo activeted at' . home_url());

}


////deactive
function radman_seo_deactivation(){
  $logFilePath = plugin_dir_path( __FILE__ ). 'log.txt';
  file_put_contents($logFilePath,date('Y-m-d H:i:s') . ': plugin Deactive!' . PHP_EOL, FILE_APPEND)

  notificator_send_message( 'Plugin Radman Seo deactiveted at' . home_url());

}
register_deactivation_hook( __FILE__ , 'radman_seo_deactivation');

function radman_seo_uninstall(){
//uninstall
delete_option('radman_seo_author');
}

register_uninstall_hook( __FILE__, 'radman_seo_uninstall' );


add_action('zalive_sidebar', function($name , $content, $is_active, $time){

  echo $time;

  ?>
  <div class="radman-seo">
    <h3>افزونه سئو رادمان</h3>
    <p>نویسنده: <?php echo $name; ?></p>
    <p>زمان مطالعه: <?php echo round(count(explode(' ' , strip_tags($content))/1)) ?> دقیقه</p>
  </div>
  <?php
} , 10 , 4 )

if(is_single()){


  $data = [
    'name' => $name, 
    'content' => get_the_content(),
    'is_active' => false,
    'time' => time()
  ];
  
  do_action_ref_array( 'zalive_sidebar', $data );

}
