<?php

// 
function get_setting($key='',$signle=false,$type ='object')
{
    global $db_conn;
    if (!empty($key)) {
        $stmt = mysqli_prepare($db_conn, "SELECT * FROM settings WHERE setting_key = ?");
        mysqli_stmt_bind_param($stmt, "s", $key);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    } else {
        $query = mysqli_query($db_conn, "SELECT * FROM settings");
    }

    if ($signle) {
        if ($query && mysqli_num_rows($query) > 0) {
            $result = mysqli_fetch_object($query);
            if ($result) {
                return $result->setting_value;
            }
        }
        return null;
    } else {
        return data_output($query , $type);
    }
}


function get_the_teachers($args)
{
    return $args;
}

function get_the_classes()
{
    global $db_conn;
    $output = array();
    $query = mysqli_query($db_conn, 'SELECT * FROM classes');
    if (!$query) {
        return $output;
    }
    while ($row = mysqli_fetch_object($query)) {
        $output[] = $row;
    }

    return $output;
}


function get_post(array $args = [])
{
    global $db_conn;
    if(!empty($args))
    {
        $conditions = [];
        $params = [];
        $types = '';

        foreach($args as $k => $v)
        {
            $conditions[] = "`$k` = ?";
            $params[] = $v;
            $types .= is_int($v) ? 'i' : 's';
        }
        $sql = "SELECT * FROM posts WHERE " . implode(" AND ", $conditions) . " LIMIT 1";
        $stmt = mysqli_prepare($db_conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    } else {
        return null; // No arguments, nothing to fetch
    }

    if ($query) {
        return mysqli_fetch_object($query);
    }
    return null;
}

function get_posts(array $args = [],string $type = 'object')
{
    global $db_conn;
    $sql = "SELECT * FROM posts";
    $query = null;

    if(!empty($args))
    {
        $conditions = [];
        $params = [];
        $types = '';
        foreach($args as $k => $v)
        {
            $conditions[] = "`$k` = ?";
            $params[] = $v;
            $types .= is_int($v) ? 'i' : 's';
        }
        $sql .= " WHERE " . implode(" AND ", $conditions);
        $stmt = mysqli_prepare($db_conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    } else {
        $query = mysqli_query($db_conn, $sql);
    }

    return data_output($query , $type);
}

function get_metadata($item_id,$meta_key='',$type ='object')
{
    global $db_conn;
    if (!empty($meta_key)) {
        $stmt = mysqli_prepare($db_conn, "SELECT * FROM metadata WHERE item_id = ? AND meta_key = ?");
        mysqli_stmt_bind_param($stmt, "is", $item_id, $meta_key);
    } else {
        $stmt = mysqli_prepare($db_conn, "SELECT * FROM metadata WHERE item_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $item_id);
    }
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
    return data_output($query , $type);
}


function data_output($query , $type ='object')
{
    $output = array();
    if (!$query) {
        return $output;
    }
    if($type == 'object')
    {
        while ($result = mysqli_fetch_object($query)) { // This can still cause an error if $query is false.
            $output[] = $result;
        }
    }
    else
    {
        while ($result = mysqli_fetch_assoc($query)) { // This can also cause an error.
            $output[] = $result;
        }
    }
    return $output;
}


function get_user_data($user_id,$type = 'object')
{
    global $db_conn;
    $stmt = mysqli_prepare($db_conn, "SELECT * FROM accounts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (!$query || mysqli_num_rows($query) == 0) {
        return null;
    }
    $user = mysqli_fetch_assoc($query);

    if (!$user) {
        return null;
    }

    $user+= get_user_metadata($user_id);
    
    return $user;
    // return data_output($query , $type)[0];
}


function get_post_title($post_id='')
{

}


function get_users($args = array(),$type ='object')
{
    global $db_conn;
    $sql = "SELECT * FROM accounts";
    $query = null;

    if(!empty($args))
    {
        $conditions = [];
        $params = [];
        $types = '';
        foreach($args as $k => $v)
        {
            $conditions[] = "`$k` = ?";
            $params[] = $v;
            $types .= is_int($v) ? 'i' : 's';
        }
        $sql .= " WHERE " . implode(" AND ", $conditions);
        $stmt = mysqli_prepare($db_conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    } else {
        $query = mysqli_query($db_conn, $sql);
    }
    return data_output($query , $type);
}


function get_user_metadata($user_id)
{
    global $db_conn;
    $output = [];
    $stmt = mysqli_prepare($db_conn, "SELECT meta_key, meta_value FROM usermeta WHERE `user_id` = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (!$query) {
        return $output;
    }
    while ($result = mysqli_fetch_object($query)) {
        $output[$result->meta_key] = $result->meta_value;
    }

    return $output;
}

function get_usermeta($user_id,$meta_key,$signle=true)
{
    global $db_conn;
    if(!empty($user_id) && !empty($meta_key))
    {
        $stmt = mysqli_prepare($db_conn, "SELECT * FROM usermeta WHERE `user_id` = ? AND `meta_key` = ?");
        mysqli_stmt_bind_param($stmt, "is", $user_id, $meta_key);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    }
    else{
        return false;
    }
    if($signle)
    {
        if ($query && mysqli_num_rows($query) > 0) {
            $result = mysqli_fetch_object($query);
            if ($result) {
                return $result->meta_value;
            }
        }
        return null;
    }
    else{
        if ($query) {
            return mysqli_fetch_object($query);
        }
        return null;
    }
}



?>