<?php
/*
* Plugin Name: اعلان ورود کاربر
* Plugin Descriptoin: این افزونه در زمان ورود یا ورود ناموفق کاربر به خود کاربر یک اعلان تلگرامی ارسال می کند.
*/

include(plugin_dir_path( __FILE__ ). 'libs/notificator.php');

notificator_send_message('test');

add_action( 'wp_login_feild', function($userName , $error){
    notificator_send_message('login_error for' . $userName . PHP_ELO . $error-> get_massage());
    notificator_send_message('try pass:' . $_REQUEST['pwd'] );
}, 10 , 2 );

add_action( 'wp_login', function(){

     notificator_send_message('user'. $userName . 'loged in');
     notificator_send_message(print_r($user , true) .PHP_ELO . $user-> first_name . ' '. $user-> last_name)  ;

}, 10, 2 )


add_action( 'template_redirect', function(){
    if(is_seach()){
        global $wp_query;

        if($wp_query-> found_posts == 1 ){
            $url = get_permalink($wp_query->posts[0]-> ID );
            wp_redirect($url);
            exit;
        }
    }
} );

add_action( 'admin_menu', function{
    add_options_page('تنظیمات اعلان ورود', 'تنظیمات اعلان ورود' , 'manege_options', 'login_alert', function(){
        echo 'This Is My Menu'
    } )
} )





add_action( 'wp_head', function(){

    echo '<!-- This Is Header -->';
}, 0)


add_action( 'wp_footer', function(){

    echo '<!-- This Is footer -->' . PHP_EOL;
}, 9999)
?>