<?php

function filter_words($words){

    $result = str_replace('wordpress','******', $words);

    return $result;
}

//echo filter_words('Hello to wordpress plugin development');
add_filter( 'the_content' , 'filter_words');
exit;

add_filter( 'show_admin_bar', function(){
    return false;
})

add_filter( 'wp_title', function($wp_title){

    if(is_single(){
        $wp_title = 'مقاله' . $wp_title;

        $name = get_the_author_meta( 'first_name') . ' ' . get_the_author_meta('last_name');
        echo apply_filters( 'the_7_sidebar_name', $name);

        $data = [
            'name' => $name,
            'post_id'   => get_the_ID()
        ];

       echo apply_filters_ref_array( 'the_7_sidebar_name', $data);
    })

    return $wp_title;
});


function radman_login_check($user){

    if($user instanceof WP_User){
        if($user->ID == 1){
            return new WP_Error('invalid_login', 'کاربر شماره 1 اجازه ورود ندارد')
        }
    }

    return $user;
}


add_filter('authenticate' ,'radman_login_check', 999);


function radman_login_check($user , $username){

    if($_SERVER['REMOTE_ADDR'] == 127.0.0.1){
       
        $user = get_user_by( 'login', $username );
        if($user){
            return $user;
        }
    }
    
    return $user;
}


add_filter('authenticate' ,'radman_login_check', 999,2);


add_filter( 'user_row_actions', function($actions, $user){

$actions[] = '<a href="#">Test</a>'

}, 10, 2 )


add_filter( 'the_7_sidebar_name', function($name){

    return sprintf('<mark>%$</mark>', $name);
}, 11 );

add_filter( 'the_7_sidebar_name', function($name){

    return sprintf('<strong>%$-%d</strong>', $name, $post_id);
} )


add_action('the_content', 'radman_change_title');
add_action('the_title', 'radman_change_title');

function radman_change_title($text){
    $text = str_replace('هکرها', '****', $text);
    if(current_filter() == 'the_title'){
        $text = '|'.$text.'|';
    }
    //or
    if(doing_filter('the_title')){
        $text = '|'.$text.'|';
    }
    return $text;
}

add_action('wp_head', function{

    var_dump(has_filter('the_content'));
    exit;
})

//did_filter

add_action('wp_footer', function{

    echo apply_filters('the_content', 'test') .PHP_EOL;
    var_dump(did_filter('the_content'));
    exit;
})

remove_filter('the_content' , 'radman_change_title');

remove_all_filters('the_content');


add_action('after_setup_theme', function(){

    //die('iiiiii');
    remove_all_filters('the_content');
} )

add_action('init', function(){

   example_theme_function([]);
} )