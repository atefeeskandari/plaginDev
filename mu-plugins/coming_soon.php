<?php
/*
* Plugin Name: Coming Soon
* Description: This is coming soon
* Plugin Author: Atefe Eskandari
* Plugin URI: https://atefeheskandari.ir/
* Version: 1.0.0
*/


if(! is_admin(  ){

    wp_die(
        "coming soon!"
    );
})