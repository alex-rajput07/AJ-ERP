<?php 
session_start();
include('../includes/config.php');
include('../includes/functions.php');

// Helper function to reduce repetition
function get_post_var($key, $default = '') {
    // Trim whitespace from input
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/**
 * Finds an existing parent or creates a new one.
 *
 * @param mysqli $db_conn The database connection.
 * @param string $father_name The father's name.
 * @param string $father_mobile The father's mobile number, used as login.
 * @return int|null The parent's account ID, or null on failure.
 */
function find_or_create_parent($db_conn, $father_name, $father_mobile) {
    // Check if a parent account exists with the given mobile number.
    $stmt = mysqli_prepare($db_conn, "SELECT id FROM `accounts` WHERE `email` = ? AND `type` = 'parent' LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $father_mobile);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $parent = mysqli_fetch_assoc($result);
        return $parent['id'];
    } else {
        // If no parent found, create a new one.
        $parent_password = password_hash($father_mobile, PASSWORD_DEFAULT);
        $insert_stmt = mysqli_prepare($db_conn, "INSERT INTO accounts (`name`, `email`, `password`, `type`) VALUES (?, ?, ?, 'parent')");
        mysqli_stmt_bind_param($insert_stmt, "sss", $father_name, $father_mobile, $parent_password);
        if (mysqli_stmt_execute($insert_stmt)) {
            return mysqli_insert_id($db_conn);
        }
    }
    return null;
}

/**
 * Adds a child's ID to a parent's 'children' usermeta.
 *
 * @param mysqli $db_conn The database connection.
 * @param int $parent_id The parent's account ID.
 * @param string $children_serialized The serialized array of children IDs.
 */
function add_child_to_parent($db_conn, $parent_id, $children_serialized) {
    $stmt = mysqli_prepare($db_conn, "INSERT INTO usermeta (`user_id`, `meta_key`, `meta_value`) VALUES (?, 'children', ?) ON DUPLICATE KEY UPDATE `meta_value` = ?");
    mysqli_stmt_bind_param($stmt, "iss", $parent_id, $children_serialized, $children_serialized);
    mysqli_stmt_execute($stmt);
}

if(isset($_POST['type']) && $_POST['type'] == 'student')
{
    $uploadOk =1;
    $user_id = !empty($_POST['user_id'])? $_POST['user_id'] : 0;
    
    // For data integrity, it's better to lock the table, count, and then insert.
    // This prevents race conditions where two students could get the same enrollment number.
    mysqli_query($db_conn, "LOCK TABLES accounts WRITE");
    $count_result = mysqli_query($db_conn, "SELECT COUNT(*) as total FROM `accounts` WHERE `type` = 'student'");
    $std_enroll = mysqli_fetch_assoc($count_result)['total'] + 1;
    mysqli_query($db_conn, "UNLOCK TABLES");
    
    $target_dir = "../dist/uploads/student-docs/";
    
    $name = get_post_var('name');
    $dob = get_post_var('dob');
    $mobile = get_post_var('mobile');
    $email = get_post_var('email');
    $address = get_post_var('address');
    $country = get_post_var('country');
    $state = get_post_var('state');
    $zip = get_post_var('zip');
    $gender = get_post_var('gender');
    $religion = get_post_var('religion');
    $category = get_post_var('category');
    
    $password = date('dmY',strtotime($dob));
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $father_name = get_post_var('father_name');
    $father_mobile = get_post_var('father_mobile');
    $mother_name = get_post_var('mother_name');
    $mother_mobile = get_post_var('mother_mobile');
    $parents_address = get_post_var('parents_address');
    $parents_country = get_post_var('parents_country');
    $parents_state = get_post_var('parents_state');
    $parents_zip = get_post_var('parents_zip');
    
    $school_name = get_post_var('school_name');
    $previous_class = get_post_var('previous_class');
    $status = get_post_var('status');
    $total_marks = get_post_var('total_marks');
    $obtain_mark = get_post_var('obtain_mark');
    $previous_percentage = get_post_var('previous_percentage');
    
    $class = get_post_var('class');
    $section = get_post_var('section');
    $subject_streem = get_post_var('subject_streem');
    $doa = get_post_var('doa');
    
    $std_enroll = isset($_POST['enrollment_no'])? $_POST['enrollment_no']  : date('Y', strtotime($doa)).date('dm', strtotime($dob)).sprintf('%06d',$std_enroll);
    $usermeta = [];

    if (isset($_FILES['documention'])) {
        $allowed_mime_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $max_size = 2 * 1024 * 1024; // 2MB

        foreach ($_FILES['documention']['name'] as $key => $value) {
            if ($_FILES["documention"]["error"][$key] === UPLOAD_ERR_OK) {
                
                // Check file size
                if ($_FILES["documention"]["size"][$key] > $max_size) {
                    $_SESSION['error_msg'] = "Sorry, your file '{$value}' is too large.";
                    $uploadOk = 0;
                    continue; // Skip this file
                }

                // More secure check using MIME type
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime_type = finfo_file($finfo, $_FILES["documention"]["tmp_name"][$key]);
                finfo_close($finfo);

                // Check file type
                if (!in_array($mime_type, $allowed_mime_types)) {
                    $_SESSION['error_msg'] = "Sorry, invalid file type for '{$value}'. Only JPG, PNG & PDF are allowed.";
                    $uploadOk = 0;
                    continue; // Skip this file
                }

                // Sanitize filename and create a unique name
                $file_ext = strtolower(pathinfo(basename($_FILES["documention"]["name"][$key]), PATHINFO_EXTENSION));
                $new_filename = $std_enroll . '_' . $key . '_' . time() . '.' . $file_ext;
                $target_file = $target_dir . $new_filename;
                if (move_uploaded_file($_FILES["documention"]["tmp_name"][$key], $target_file)) {
                    $usermeta[$key] = $new_filename;
                }
            }
        }
    }

    $type = get_post_var('type');
    $date_add = date('Y-m-d');
    
    $payment_method = get_post_var('payment_method');
    
    
    
    $usermeta += array(
        'dob' => $dob,
        'mobile' => $mobile,
        'payment_method' => $payment_method,
        'class' => $class,
        'address' => $address,
        'country' => $country,
        'state' => $state,
        'zip' => $zip,
        'gender' => $gender,
        'religion' => $religion,
        'category' => $category,
        'father_name' => $father_name,
        'father_mobile' => $father_mobile,
        'mother_name' => $mother_name,
        'mother_mobile' => $mother_mobile,
        'parents_address' => $parents_address,
        'parents_country' => $parents_country,
        'parents_state' => $parents_state,
        'parents_zip' => $parents_zip,
        'school_name' => $school_name,
        'previous_class' => $previous_class,
        'status' => $status,
        'total_marks' => $total_marks,
        'obtain_mark' => $obtain_mark,
        'previous_percentage' => $previous_percentage,
        'section' => $section,
        'subject_streem' => $subject_streem,
        'doa' => $doa,
        'enrollment_no' => $std_enroll,
    );
    

    // Update existing student
    if($user_id)
    {  
        foreach ($usermeta as $key => $value) {

            $check_stmt = mysqli_prepare($db_conn, "SELECT meta_id FROM `usermeta` WHERE `user_id` = ? AND `meta_key`= ?");
            mysqli_stmt_bind_param($check_stmt, "is", $user_id, $key);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);

            if(mysqli_num_rows($check_result) > 0){
                $update_stmt = mysqli_prepare($db_conn, "UPDATE `usermeta` SET `meta_value`= ? WHERE `user_id` = ? AND `meta_key`= ?");
                mysqli_stmt_bind_param($update_stmt, "sis", $value, $user_id, $key); // Note: value can be int or string, 's' is safer
                mysqli_stmt_execute($update_stmt);
            }
            else{
                $insert_stmt = mysqli_prepare($db_conn, "INSERT INTO usermeta (`user_id`,`meta_key`,`meta_value`) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($insert_stmt, "iss", $user_id, $key, $value);
                mysqli_stmt_execute($insert_stmt);
            }
        }
        $_SESSION['success_msg'] = 'User has been successfully updated';
    }
    // Create new student
    else
    {    
        // Use the hashed password for security.
        $stmt = mysqli_prepare($db_conn, "INSERT INTO accounts (`name`,`email`,`password`,`type`) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashed_password, $type);
        if(mysqli_stmt_execute($stmt))
        {
            $user_id = mysqli_insert_id($db_conn);
        }

        // Refactored Parent Registration
        $parent_id = find_or_create_parent($db_conn, $father_name, $father_mobile);

        if ($parent_id) {
            // Get existing children and add the new one
            $parent_meta = get_user_metadata($parent_id);
            $children = isset($parent_meta['children']) ? unserialize($parent_meta['children']) : [];
            if (!is_array($children)) { $children = []; } // Ensure it's an array

            if (!in_array($user_id, $children)) { $children[] = $user_id; }
            
            add_child_to_parent($db_conn, $parent_id, serialize($children));
        }

        foreach ($usermeta as $key => $value) {
            $stmt = mysqli_prepare($db_conn, "INSERT INTO usermeta (`user_id`,`meta_key`,`meta_value`) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iss", $user_id, $key, $value);
            mysqli_stmt_execute($stmt);
        }
    
        $months = array('january', 'fabruary', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december');
    
        $att_data = [];
        for ($i = 1; $i <= 31; $i++) { 
            $att_data[$i] = [
                'signin_at' => '',
                'signout_at' => '',
                'date' => $i
            ];
        }
        $att_data = serialize($att_data);
        foreach ($months as $key => $value) {
            $stmt = mysqli_prepare($db_conn, "INSERT INTO `attendance` (`attendance_month`,`attendance_value`,`std_id`) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssi", $value, $att_data, $user_id); // Note: std_id might be a foreign key
            mysqli_stmt_execute($stmt);
        }
        
        $_SESSION['success_msg'] = 'User has been successfully registered';
    
        
    }
    

    $response = array(
        'success' => TRUE,
        'std_id' => $user_id
    );
    // The AJAX call expects a redirect, so we don't need to output JSON.
    // A simple success status is enough if we want to handle it differently in JS.
    // For now, the JS handles the redirect, so this file can just exit.
}

?>