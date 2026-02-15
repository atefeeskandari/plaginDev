<?php

defined('ABSPATH') || exit;

function radman_custom_style_menu_content(){

   
if($savedStyle && $savedScript){
    $notice = [
        'type' => 'success', 
        'message' => 'تنظیمات با موفقیت ذخیره شد',
    ];

}else{
    $notice = [
        'type' => 'error', 
        'message' => 'تنظیمات با موفقیت ذخیره نشد',
    ];
  

    }

    include(RADMAN_CUSTOM_STYLE_VIEW .'custom_style_page.php');
}


function radman_custom_script_menu_content(){

    include(RADMAN_CUSTOM_STYLE_VIEW .'custom_script_page.php');
}

function radman_help_tabs($screen, $tab){

    if($tab['id'] == 'style-help-tab2'){
        echo 'tab2: ';
    }else{
        echo 'tab1: ';
    }
    echo 'This is my help';
}

function radman_proccess_form(){

    // manege help tabs

    $screen = get_current_screen();
    $screen-> add_help_tabs([

        'title'    => 'راهنمای استایل',
        'id'       => 'style-help-tab',
        'content'  => 'راهنمای استایل در اینجا',
        'callback' => 'radman_help_tabs',
        'priority' => 16,
    ]);

    $screen-> add_help_tabs([

        'title'    => '2راهنمای استایل',
        'id'       => 'style-help-tab2',
        'content'  => '2راهنمای استایل در اینجا',
        'callback' => 'radman_help_tabs',
        'priority' => 15,
    ]);

    $screen-> set_help_sidbar(

        '<p>سلام</p>
        <p><a href="http://google.com" target="_blank">مشاهده مستندات</a></p>
        '
    );

    $GLOBALS['custom_style_notices'] = false;

    if(isset($_POST['custom-style'])){
        $style  = trim($_POST['custom-style']);
        $script = trim($_POST['custom-script']);

        update_option('radman-costum-style' , '$style');
        update_option('radman-costum-script' , '$script');

        $savedStyle  = get_option('radman-costum-style' ,'');
        $savedScript = get_option('radman-costum-script' , '');

        $notice = [
            'type' => 'success', 
            'message' => 'تنظیمات با موفقیت ذخیره شد',
        ];

        $GLOBALS['custom_style_notices'] = $notice; 
}
}
function radman_custom_style_menu(){

   $menu_sufixx = add_menu_page( 
     'custom style',
     'استایل سفارشی',
     'استایل سفارشی',
     'manage_options', 
     'radman-custom-style',
     'radman_custom_style_menu_content',
     //'none'
      //RADMAN_CUSTOM_STYLE_IMAGES . 'theme_icon.png'
      'dashicons-media-code',
      67
    );

    add_action('load-'.$menu_sufixx, 'radman_proccess_form' );
    add_action('load.tools.php' ,'radman_proccess_form');
}

// add_action( 'load-' . , $menu_sufixx , function(){
//     die('menu loaded');
// } )

$submenu_sufixx = add_submenu_page(
 //'radman_custom_style', or
//'edit_comments.php',
 'upload.php',
 'اسکریپت سفارشی',
 'اسکریپت سفارشی',
 'manage_options',
 'radman_custom_script',
 'radman_custom_script_menu_content',
);
// برای افزودن زیر منو به منوهای وردپرس از 

$submenu_sufixx = add_media_page(
  
    'اسکریپت سفارشی',
    'اسکریپت سفارشی',
    'manage_options',
    'radman_custom_script',
    'radman_custom_script_menu_content',
   );

// add_action( 'load-' . , $submenu_sufixx , function(){
//     die('submenu loaded');
// } )

add_action('admin_menu' , 'radman_custom_style_menu');

add_action('admin_head' , function(){
    ?>
    <style type='text/css'>
        a.toplevel_page_radman_custom_style .wp_menu_image{
            background: url('<?php echo RADMAN_CUSTOM_STYLE_IMAGES;?> theme_icon.png') no_repeat center;
            background-size: 70%;
        }

    </style>
    <?php
    
})

function radman_get_menu_positoin($slag , $menu){
    
    foreach($menu as $positoin => $menu_item){
        if($menu_item[2] == $slag)
        return $positoin;
    }
    return false;
}

add_action('admin_init' , function(){
    global $pagenow;
    if($pagenow == 'upload.php'){
        wp_die('شما اجازه دسترسی به این بخش را ندارید.')
    }

    if($pagenow == 'export.php'){
        wp_die('شما اجازه دسترسی به این بخش را ندارید.')
    }

    if($pagenow == 'export.php' && isset($_GET['page'] && $_GET['page'] == 'radman-costum-style.php')){
        wp_die('شما اجازه دسترسی به این بخش را ندارید.')
    }
});

function radman_manage_menues(){
    global $menu;
    global $submenu;
    $stylePos = radman_get_menu_positoin('radman_custom_style.php', $menu);
    if($stylePos !== FALSE){
        $menu[$stylePos][1] = 'sgsdgoogmiwhsnfv';
    }

    remove_menu_page( 'upload.php' );
    remove_submenu_page('tools.php', 'export.php');

    $uploadSub = isset($submenu['upload.php']) ? ['upload.php']: [];
    $uploadPos = radman_get_menu_positoin('upload.php', $uploadSub);
    $scriptPos = radman_get_menu_positoin('radman_custom_script.php', $uploadSub);

    if($uploadPos >= 0 && $scriptPos >= 0){

    $uploadBackup              =  $uploadSub[$uploadPos];
    $uploadSub[$uploadPos]     =  $uploadSub[$scriptPos];
    $uploadSub[$scriptPos]     =  $uploadBackup;
    $submenu['upload.php']     = $uploadSub;
    }

    $commentPos  = radman_get_menu_positoin('edit_comments.php', $menu);
    $postPos     = radman_get_menu_positoin('edit.php' , $menu);

    if($commentPos === FALSE || $postPos === FALSE){
        return;
    }

    $commentBackup         =  $menu[$commentPos];
    $menu[$commentPos]     =  $menu[$postPos];
    $menu[$postPos]        =  $commentBackup;


    //print_r($menu); exit;
   //print_r($submenu); exit;
}
add_action('admin_menu' , 'radman_manage_menues', 999);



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