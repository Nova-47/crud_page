<?php

/** 
 * Tikmzone
*/ 
date_default_timezone_set('Asia/Seoul');

/**
 * Error handling
 */

ini_set('display_errors','Off');

/**
 * Database Connection(My SQLi)
 */
($GLOBALS['DB_CONNECTION'] = mysqli_connect(
    'localhost',
    'root',
    '0830',
    'phpBlog',
)) || exit;
register_shutdown_function(function(){
    if (array_key_exists('DB_CONNECTION', $GLOBALS) && $GLOBALS['DB_CONNECTION']) {
        mysqli_close($GLOBALS['DB_CONNECTION']);
    }
});

/** 
* Session
*/
ini_set('session.gc_maxlifetime',1440);
session_set_cookie_params(1440);

session_start();