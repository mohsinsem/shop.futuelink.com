<?php

function last_query()
{
	$CI = &get_instance();
	echo $CI->db->last_query();
	//exit();
}