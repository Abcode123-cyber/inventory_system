<?php defined('BASEPATH') OR exit('No direct script access allowed');
    // getSingleAllRecord
    // getMultipleAllRecord
        // getSingleRecordLeftJoin
        // getMultipleRecordLeftJoin
        // getSingleSpecificRecord
        // getMultipleSpecificRecord
        // getSingleWithComparism
        // getMultipleWithComparism
    // getCummulative
        // getLastInsertedRecord
        // getFirstInsertedRecord
    // addRecord
    // deleteFromRecord
    // addBatchRecord
    // updateRecord
    // download_to_csv
        // upload_from_csv
        // sendSMS
        // sendEmail
class Site extends CI_Model
{
    public $apiKey;
    public function __construct()
    {
        parent::__construct();
        $this->apiKey = "25d55ad283aa400af464c76d713c07ad";
    }

    public function getMultipleRecordLeftJoin($returned_value, $table, $table2, $table1_join_f, $table2_join_f, $where = null, $table3 = null, $table3_join_f = null){

        if(!$table3 && !$table3_join_f ){
            if($where){
                $qry = "SELECT ". $returned_value ." FROM `".$table."`"." LEFT JOIN `". $table2."`"." ON `".$table."`.`".$table1_join_f."` = `".$table2."`.`".$table2_join_f."`"." WHERE ".$where;
            }
            else{
                $qry = "SELECT ". $returned_value ." FROM `".$table."`"." LEFT JOIN `.".$table2."`"." ON `".$table."`.`".$table1_join_f."` = `".$table2."`.`".$table2_join_f."`";
            }
        }
        else{
            if($where){
                $qry = "SELECT ". $returned_value ." FROM `".$table."`"." LEFT JOIN `". $table2."`"." ON `".$table."`.`".$table1_join_f."` = `".$table2."`.`".$table2_join_f."`"." LEFT JOIN `". $table3."`"." ON `".$table."`.`".$table1_join_f."` = `".$table3."`.`".$table3_join_f."`"." WHERE ".$where;
            }
            else{
                $qry = "SELECT ". $returned_value ." FROM `".$table."`"." LEFT JOIN `". $table2."`"." ON `".$table."`.`".$table1_join_f."` = `".$table2."`.`".$table2_join_f."`"." LEFT JOIN `". $table3."`"." ON "."`".$table."`.`".$table1_join_f."` = `".$table3."`.`".$table3_join_f."`";
            }
        }
        $q = $this->db->query($qry);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $rec[] = $row;
            }
            return $rec;
        }
        return FALSE;
    }

    public function getRegisteredCourse($student_id, $session) {
        $this->db->select("concat(staffrecord.firstname,' ',staffrecord.lastname) as teacher_name, teacher_class.teacher_class_id, class.class_id, teacher_class.session_id, courses.id, courses.dept_id, courses.level_id")
        ->join('teacher_class', 'teacher_class.class_id = student.class_id', 'left')
        ->join('class', 'class.class_id = teacher_class.class_id', 'left')
        ->join('courses', 'courses.id = teacher_class.subject_id', 'left')
        ->join('staffrecord', 'staffrecord.teacher_id = teacher_class.teacher_id', 'left')
        ->where('session_id', $session)
        ->where('student.id', $student_id);
        $q = $this->db->get('student');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function download_to_csv($filename, $header, $query_string){
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');

        $q = $this->db->query($query_string);
        $delimiter = ",";
        $nuline    = "\r\n";
        $header = $header;

        force_download($filename, $this->dbutil->csv_from_result($q, $delimiter, $nuline, $header));
    }

    public function updateRecord($data, $table, $fields = array()){
        if(empty($fields)){
            $dat = $this->db->update($table, $data);
            return true;
        }
        else{
            $dat = $this->db->update($table, $data, $fields);
            return true;           
        }
        return false;
    }

    public function deleteFromRecord($table, $condition){
        $qry = "DELETE FROM ".$table." WHERE ". $condition;
        if( $this->db->query($qry) ) {
            return true;
        }
        return false;
    }

    public function addRecord($data, $table){
        if($this->db->insert($table, $data)){
            return $this->db->insert_id();
        }
        return false;
    }

    public function addBatchrecord($table, $data){
        if($this->db->insert_batch($table, $data)) {         
            return true; 
        }
        return false;
    }

    public function getCummulativeById($table, $sum_field, $alias, $fields = array()){
        if(empty($fields)){
            $this->db->select('(SELECT SUM($sum_field) FROM $table) AS $alias', FALSE); 
        }
        else{
            $this->db->select('(SELECT SUM($sum_field) FROM $table WHERE $fields) AS $alias', FALSE);
        }
        $query = $this->db->get($table);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getRecordCompare($table, $sort_f, $sort_k, $compare, $fields = array()){
        $qry = "SELECT * FROM ".$table." WHERE `".$field1 ."` ".$compare. "'".$data1 ."' AND `".$field2."`"." = '".$data2."' ORDER BY ".$sort_f ." ".$sort_k;
        $q = $this->db->query($qry);
        if($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    } 

    public function getSingleSpecificRecord($table, $fields = array(), $field_spec = array()){
        if(empty($fields)){
            $q = $this->db->get($table);
        }
        else{
            $q = $this->db->get_where($table, $fields);
        }
        if( $q->num_rows() > 0 ) {
            return $q->row();
        }
        return false;


        $this->db->select("users.username as matric_no, users.avatar, users.phone, CONCAT(kin_users.surname, ' ', kin_users.first_name, ' ', kin_users.last_name) as fullname")
        ->join('users', 'users.username=classroom_students.matric_no', 'left')
        ->where('classroom_students.session_id', $session)
        ->where('classroom_students.level_id', $level)
        ->where('classroom_students.dept_id', $dept);
        $q = $this->db->get('classroom_students');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getSingleAllRecord($table, $fields = array()){
        if(empty($fields)){
            $q = $this->db->get($table);
        }
        else{
            $q = $this->db->get_where($table, $fields);
        }
        return ($q->num_rows() > 0) ? $q->row() : false;
    }

	public function getMultipleAllRecord($sort_f, $sort_k, $table, $fields = array()){
        // $this->db->distinct();
        // $this->db->select($sort_f);
        if(empty($fields)){
            $this->db->order_by($sort_f, $sort_k);
            $q = $this->db->get($table);
        }
        else{
            $this->db->order_by($sort_f, $sort_k);
            $q = $this->db->get_where($table, $fields);
        }
        
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $rec[] = $row;
            }
            return $rec;
        }
        return FALSE;        
    }
    public function getAllColumnsByDistinctValue($distinctColumn, $table) {
        // Select distinct values from the specified column
        $this->db->distinct();
        $this->db->select($distinctColumn);
    
        $query = $this->db->get($table);
    
        // Check if there are any distinct values
        if ($query->num_rows() > 0) {
            $distinctValues = $query->result_array();
    
            // Retrieve all columns for each distinct value
            $result = array();
    
            foreach ($distinctValues as $value) {
                $this->db->where($distinctColumn, $value[$distinctColumn]);
                $query = $this->db->get($table);
    
                if ($query->num_rows() > 0) {
                    $result[] = $query->row_array();
                    // if () {
                    //     # code...
                    // }
                }
            }
    
            return $result;
        } else {
            $ans = "no data available";
            return $ans; // No distinct values found
        }
    }
    

    public function getRecordLeftJoin($order_by, $order_direction, $table, $join_table, $table_f, $join_table_f, $join_type, $where = array()) {
        $this->db->join($join_table, "$table.$table_f = $join_table.$join_table_f", $join_type);

        if (!$where) {
            $q = $this->db->get($table);
        } else {
            $this->db->where($where);
            $q = $this->db->get($table);
        }
        if ($order_by) {
            $this->db->order_by($order_by, $order_direction);
        }
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $rec[] = $row;
            }
            return $rec;
        }
        return FALSE;
    }
    public function sendSMS($message, $mobiles){
        header("Access-Control-Allow-Origin: *");
        //rebuild form data
        $postdata = http_build_query(
            array(
                'username'  => 'kay4dgreat@gmail.com',
                'password'  => 'Adekunle@2023',
                'message'   => $message,
                'mobiles'   => $mobiles,
                'sender'    => 'AGMCS-LTD',
            )
        );
        //prepare a http post request
        $opts = array('http' =>
            array(
                'method'  => 'POST',
                'header'  => 'Content-type: application/x-www-form-urlencoded',
                'content' => $postdata
            )
        );
        //create a stream to communicate with betasms api
        $context  = stream_context_create($opts);
        //get result from communication
        $result = file_get_contents('http://login.betasms.com/api/', false, $context);
        //return result to client, this will return the appropriate respond code
        return $result;
        // echo $result; die();
    }
    public function send_email($to, $subject, $message, $from = NULL, $from_name = NULL, $attachment = NULL, $cc = NULL, $bcc = NULL) {
        $this->load->library('email');
        $config['protocol'] = $this->Settings->protocol;
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        if ($this->Settings->protocol == 'smtp') {
            $config['smtp_host'] = $this->Settings->smtp_host;
            $config['smtp_user'] = $this->Settings->smtp_user;
            $config['smtp_pass'] = $this->Settings->smtp_pass;
            $config['smtp_port'] = $this->Settings->smtp_port;
        } elseif ($this->Settings->protocol == 'sendmail') {
            $config['mailpath'] = $this->Settings->mailpath;
        }
        $this->email->initialize($config);

        if ($from && $from_name) {
            $this->email->from($from, $from_name);
        } elseif($from) {
            $this->email->from($from, $this->Settings->site_name);
        }else {
            $this->email->from($this->Settings->default_email, $this->Settings->site_name);
        }

        $this->email->to($to);
        if ($cc) {
            $this->email->cc($cc);
        }
        if ($bcc) {
            $this->email->bcc($bcc);
        }
        $this->email->subject($subject);
        $this->email->message($message);
        if ($attachment) {
            if(is_array($attachment)) {
                $this->email->attach($attachment['file'], '', $attachment['name'], $attachment['mine']);
            } else {
                $this->email->attach($attachment);
            }
        }

        if ($this->email->send()) {
            //echo $this->email->print_debugger(); die();
            return TRUE;
        } else {
            //echo $this->email->print_debugger(); die();
            return FALSE;
        }
    }
    public function getLogin($data, $table)
    {
        $q = $this->db->get_where($table, array('username' => $data['username'], 'password' => $data['password']));
        if( $q->num_rows() > 0 ) {
            return $q->row();
        } 
        return FALSE;
    }
    public function getLoginByAppId($data, $table)
    {
        $q = $this->db->get_where($table, array('applicant_number' => $data['username'], 'password' => $data['password']));
        if( $q->num_rows() > 0 ) {
            return $q->row();
        } 
        return FALSE;
    }
    public function getLoginByEmail($data, $table)
    {
        $q = $this->db->get_where($table, array('email' => $data['username'], 'password' => $data['password']));
        if( $q->num_rows() > 0 ) {
            return $q->row();
        } 
        return FALSE;
    }
    public function getLoginPhone($data, $table)
    {
        $q = $this->db->get_where($table, array('phone_number' => $data['username'], 'password' => $data['password']));
        if( $q->num_rows() > 0 ) {
            return $q->row();
        } 
        return FALSE;
    }    
}