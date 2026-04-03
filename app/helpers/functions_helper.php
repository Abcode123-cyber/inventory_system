<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

function compare_values($value1, $value2) {
    if ($value1 === "Monday" && $value2 === "1") {
        return "A1";
    } 
    elseif ($value1 === "Monday" && $value2 === "2") {
        return "A2";
    }
    elseif ($value1 === "Monday" && $value2 === "3") {
        return "A3";
    }
    elseif ($value1 === "Monday" && $value2 === "4") {
        return "A4";
    } 
    else {
        return "A000";
    }
}
function handleFileUpload($inputName) {
    // Get the user_id (you may need to adjust how you get the user_id)
    $user = $this->session->userdata('user');
     $user_id = $user["user_id"];

    // Create a folder based on the user_id if it doesn't exist
    $uploadPath = 'member_uploads/' . $user_id . '/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }


    // Configure upload settings
    $config['upload_path']   = $uploadPath;
    $config['allowed_types'] = 'gif|jpg|png';
    $config['max_size']      = 10240;

    // Load the upload library
    $this->load->library('upload', $config);

    // Perform the file upload
    if ($this->upload->do_upload($inputName)) {
        // File uploaded successfully
        return $this->upload->data('file_name');
        // Example usage
    } else {
        // File upload failed
        $error = $this->upload->display_errors();
        echo $error;
        return false;
    }
}


?>