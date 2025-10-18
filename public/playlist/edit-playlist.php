<?php
if( ! defined( 'ABSPATH' ) ){
    exit;
}

do_action( 'shawkygroup/playlist/form', array('type'=>'edit','term_id' => $_GET['playlist']) );