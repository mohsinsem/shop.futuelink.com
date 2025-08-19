<?php


class Telegram_model extends CI_Model
{

	public function setUserCode($id, $code){
		$this->db->set('telegramcode',$code);
		$this->db->where('UserId',$id);
		$this->db->update('tbl_gf_users');

	}

}
