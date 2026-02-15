<?php
/**
* Plugin Name: استایل سفارشی رادمان
*/

defined('ABSPATH') || exit;
defined('RADMAN_CUSTOM_STYLE_ADMIN_PATH', plugin_dir_path(__FILE__). 'admin/');
defined('RADMAN_CUSTOM_STYLE_VIEW', plugin_dir_path(__FILE__). 'view/');
defined('RADMAN_CUSTOM_STYLE_IMAGES', plugin_dir_url(__FILE__). 'images/');



if(is_admin()){
    include( RADMAN_CUSTOM_STYLE_ADMIN_PATH . 'menues.php');

}else{

    add_action('wp_head' , function(){
        $savedStyle  = get_option('radman-costum-style' ,'');
        printf('<style>%s</style>' , $savedStyle);
        
  });

    add_action('wp_footer' , function(){
        $savedScript = get_option('radman-costum-script' , '');
        printf('<style>%s</style>' , $savedScript);
       
    } , 999);
}


add_action('admin_bar_menu' , function($wp_admin_bar){

    $wp_admin_bar->add_group([

        'id' => 'custom-style-group'
    ]);

    $title = sprintf('<img src="%stheme_icon.png" withs="24" height ="24" 
    style= "with= 18px; margin-left=5px; positon=relative; top=4px"/>استایل سفارشی', RADMAN_CUSTOM_STYLE_IMAGES);

    $wp_admin_bar->remove_menu('wp-logo');

    $wp_admin_bar->add_menu([

        //'parent'=> 'site_name',
        'id'    => 'custom-style-group',
        'title' => $title,
        'href'  => admin_url('www.google.com'),
        'meta'  => [

            'html'    => '<div class= "drop_down">This is drop down</div>',
            'class'   => 'class_a class_b',
            'rel'     => 'noopener',
            'onclick' => 'consol.log("Ok") return false;',
            'target'  => '_blank',
            'title'   => 'This is description'
        ]
         
    ]);

    $wp_admin_bar->add_menu([

        'parent'=> 'custom-style',
        'id'    => 'custom-script',
        'title' => 'اسکریپت سفارشی',
        'href'  => admin_url('www.google.com-gmail'),
         
    ]);
} ,99);



add_action('admin_bar_menu' , function($wp_admin_bar){

   if(is_single){

    $wp_admin_bar->add_menu([

        'id'    => 'mobile_friendly_check',
        'title' => 'check mobile friendly',
        'href'  => 'www.google.com/test/mobile/friendy' .get_the_permalinke(),
         'meta' =>[
          'target' => '_blank'
         ]
    ]);

   }

 
} ,99);