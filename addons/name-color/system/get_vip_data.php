<?php
require('../../../system/config_session.php');
global $mysqli;

$vip_data = array();
$get_vip = $mysqli->query("SELECT boom_users_vip.*, boom_users.user_name, boom_users.user_cover, boom_users.user_cover_type FROM boom_users_vip LEFT JOIN boom_users ON boom_users_vip.uid = boom_users.user_id");

if($get_vip && $get_vip->num_rows > 0){
    while($v = $get_vip->fetch_assoc()){
        if(!empty($v['user_name'])){
            $vip_data[$v['user_name']] = array(
                'uid'           => (int)$v['uid'],
                'color'         => $v['n_color'], 
                'frame'         => $v['n_frame'], 
                'emo'           => $v['n_emo'], 
                'verify'        => (string)$v['n_verify'], 
                'shape'         => isset($v['n_shape']) ? (string)$v['n_shape'] : '',
                'p_icon'        => isset($v['p_icon']) ? $v['p_icon'] : '',
                'p_text'        => isset($v['p_text']) ? $v['p_text'] : '',
                'p_btn'         => isset($v['p_btn'])  ? $v['p_btn']  : '',
                'p_font'        => isset($v['p_font']) ? $v['p_font'] : '',
                'p_size'        => isset($v['p_size']) ? $v['p_size'] : '',
                'p_weight'      => isset($v['p_weight']) ? $v['p_weight'] : '',
                'c_likes'       => isset($v['custom_likes']) ? (int)$v['custom_likes'] : 0,
                'admin_badge'   => isset($v['admin_badge']) ? (string)$v['admin_badge'] : '',
                'cover'         => isset($v['user_cover']) ? $v['user_cover'] : '',
                'cover_type'    => isset($v['user_cover_type']) ? $v['user_cover_type'] : 'image',
                'p_lock'        => isset($v['profile_lock']) ? (int)$v['profile_lock'] : 0,
                'p_lock_rank'   => isset($v['profile_lock_rank']) ? (int)$v['profile_lock_rank'] : 0,
                'n_font'        => isset($v['n_font']) ? (string)$v['n_font'] : '',
                'n_bg_c1'       => isset($v['n_bg_c1']) ? (string)$v['n_bg_c1'] : '',
                'n_bg_c2'       => isset($v['n_bg_c2']) ? (string)$v['n_bg_c2'] : '',
                'n_bg_s_type'   => isset($v['n_bg_s_type']) ? (int)$v['n_bg_s_type'] : 0,
                'n_bg_s_color'  => isset($v['n_bg_s_color']) ? (string)$v['n_bg_s_color'] : '',
                'l_bg_c1'       => isset($v['l_bg_c1']) ? (string)$v['l_bg_c1'] : '',
                'l_bg_c2'       => isset($v['l_bg_c2']) ? (string)$v['l_bg_c2'] : '',
                'l_bg_img'      => isset($v['l_bg_img']) ? (string)$v['l_bg_img'] : '',
                'n_avatar_gif'  => isset($v['n_avatar_gif']) ? (string)$v['n_avatar_gif'] : '',
                'l_bg_s_type'   => isset($v['l_bg_s_type']) ? (int)$v['l_bg_s_type'] : 0,
                'l_bg_s_color'  => isset($v['l_bg_s_color']) ? (string)$v['l_bg_s_color'] : '',
                'p_effect'         => isset($v['p_effect']) ? (string)$v['p_effect'] : '',
                'chat_t_c1' => isset($v['chat_t_c1']) ? (string)$v['chat_t_c1'] : '', 'chat_t_c2' => isset($v['chat_t_c2']) ? (string)$v['chat_t_c2'] : '', 'chat_t_type' => isset($v['chat_t_type']) ? (int)$v['chat_t_type'] : 0, 'chat_t_eff' => isset($v['chat_t_eff']) ? (int)$v['chat_t_eff'] : 0, 'chat_font' => isset($v['chat_font']) ? (string)$v['chat_font'] : '', 'chat_size' => isset($v['chat_size']) ? (string)$v['chat_size'] : '14px', 'chat_b_c1' => isset($v['chat_b_c1']) ? (string)$v['chat_b_c1'] : '', 'chat_b_c2' => isset($v['chat_b_c2']) ? (string)$v['chat_b_c2'] : '', 'chat_b_type' => isset($v['chat_b_type']) ? (int)$v['chat_b_type'] : 0, 'chat_b_eff' => isset($v['chat_b_eff']) ? (int)$v['chat_b_eff'] : 0, 'chat_anim' => isset($v['chat_anim']) ? (int)$v['chat_anim'] : 0,

                'p_effect_type'    => isset($v['p_effect_type']) ? (string)$v['p_effect_type'] : '',
                'p_effect_opacity' => isset($v['p_effect_opacity']) ? (string)$v['p_effect_opacity'] : '0.5',
                
               
            );
        }
    }
}
echo json_encode($vip_data);
die();
?>
