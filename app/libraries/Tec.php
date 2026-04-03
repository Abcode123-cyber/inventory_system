<?php defined('BASEPATH') OR exit('No direct script access allowed');
/*
 *  ==============================================================================
 *  Author	: Mian Saleem
 *  Email	: saleem@tecdiary.com
 *  Web		: http://tecdiary.com
 *  ==============================================================================
 */

class Tec {

    public function __construct() {

    }

    public function __get($var) {
        return get_instance()->$var;
    }
    
    public function getMultipleAllRecord($sort_f, $sort_k, $table, $fields = array()){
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

    public function getRecordLeftJoin($table, $join_table, $table_f, $join_table_f, $join_type){
        $this->db->join($join_table, "'".$table.".".$table_f ."=". $join_table.".".$join_table_f."'", $join_type); 
        $q = $this->db->get($table);  

        
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $rec[] = $row;
            }
            return $rec;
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
        if( $q->num_rows() > 0 ) {
            return $q->row();
        }
        return false;
    }  
}
