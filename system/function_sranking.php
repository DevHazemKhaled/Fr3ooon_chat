<?php
 

function botRank(){
	return 69;
}

/* ============================================================
   📋 قائمة الرتب الكاملة (مرتبة تصاعدياً)
   ============================================================ */
function rankList(){
	return array(
		// ===== النظام =====
		0, 999,
		// ===== الأعضاء العاديون (1-20) =====
		1, 2, 3, 4, 5, 6, 7, 8, 9, 10,
		11, 12, 13, 14, 15, 16, 17, 18, 19, 20,
		// ===== الأعضاء النشطون (21-29) =====
		21, 22, 23, 24, 25, 26, 27, 28, 29,
		// ===== الأعضاء الفضيون (30-39) =====
		30, 31, 32, 33, 34, 35, 36, 37, 38, 39,
		// ===== الأعضاء الذهبيون (40-49) =====
		40, 41, 42, 43, 44, 45, 46, 47, 48, 49,
		// ===== الأعضاء الماسيون (50-59) =====
		50, 51, 52, 53, 54, 55, 56, 57, 58, 59,
		// ===== الأعضاء الملكيون (60-65) =====
		60, 61, 62, 63, 64, 65,
		// ===== رتب مميزة =====
		66,                             // Premuim
		69,                             // البوت (Bot)
		71, 72, 73, 74, 75,             // فريق الدعم
		77, 78,                         // مشرف / مدير
		80, 81,                         // أدمن / سوبر أدمن
		83, 85,                         // مالك / مالك VIP
		90, 95,                     // صاحب الموقع / Fr3on / Developer spider
		100,101                             // Developer
	);
}

/* ============================================================
   🎨 أيقونة كل رتبة (مرتبة تصاعدياً)
   ============================================================ */
function rankIcon($rank){
	switch($rank){
		/* ===== النظام ===== */
		case 0:
			return 'guest.svg';
		case 999:
			return 'user.svg';

		/* ===== الأعضاء العاديون (1-20) ===== */
		case 1:  case 2:  case 3:  case 4:  case 5:
		case 6:  case 7:  case 8:  case 9:  case 10:
		case 11: case 12: case 13: case 14: case 15:
		case 16: case 17: case 18: case 19: case 20:
			return 'user.svg';

		/* ===== الأعضاء النشطون (21-29) ===== */
		case 21: case 22: case 23: case 24: case 25:
		case 26: case 27: case 28: case 29:
			return 'rank_1790605294_6312.svg';

		/* ===== الأعضاء الفضيون (30-39) ===== */
		case 30: case 31: case 32: case 33: case 34:
		case 35: case 36: case 37: case 38: case 39:
			return 'rank_1790605409_8610.svg';

		/* ===== الأعضاء الذهبيون (40-49) ===== */
		case 40: case 41: case 42: case 43: case 44:
		case 45: case 46: case 47: case 48: case 49:
			return 'rank_1790605524_3273.svg';

		/* ===== الأعضاء الماسيون (50-59) ===== */
		case 50: case 51: case 52: case 53: case 54:
		case 55: case 56: case 57: case 58: case 59:
			return 'rank_1790605630_7340.svg';

		/* ===== الأعضاء الملكيون (60-65) ===== */
		case 60: case 61: case 62: case 63: case 64: case 65:
			return 'rank_1790605708_5951.svg';

		/* ===== رتب مميزة ===== */
		case 66:
			return 'rank_1790606092_1375.svg';   // Premuim
		case 69:
			return 'bot.svg';                     // Bot

		/* ===== فريق الدعم (71-75) ===== */
		case 71:
			return 'rank_1790606359_6109.svg';
		case 72:
			return 'rank_1790606386_1657.svg';
		case 73:
			return 'rank_1790606398_4220.svg';
		case 74:
			return 'rank_1790606409_8776.svg';
		case 75:
			return 'rank_1790606442_6459.svg';

		/* ===== الإدارة (77-81) ===== */
		case 77:
			return 'rank_1790606548_5129.svg';   // Moderator
		case 78:
			return 'rank_1790606630_4603.svg';   // Director
		case 80:
			return 'rank_1790606676_8912.svg';   // Admin
		case 81:
			return 'rank_1790606697_1480.svg';   // Super Admin

		/* ===== المالك (83-90) ===== */
		case 83:
			return 'rank_1790606769_4944.svg';   // Owner
		case 85:
			return 'rank_1790606811_2038.svg';   // Owner VIP
		case 90:
			return 'rank_1790606888_8376.svg';   // صاحب الموقع

		/* ===== مستويات خاصة ===== */
		case 95:
			return 'rank_1790606984_6954.svg';   // Fr3on
		case 100:
			return 'rank_1790607285_3757.png';   // Developer spider
		case 101:
			return 'rank_1790606217_2446.svg';   // Developer

		default:
			return 'user.svg';
	}
}

/* ============================================================
   🏷️ عنوان كل رتبة (مرتبة تصاعدياً)
   ============================================================ */
function rankTitle($rank){
	global $lang;
	switch($rank){
		/* ===== النظام ===== */
		case 0:
			return $lang['guest'];
		case 999:
			return $lang['nobody'];

		/* ===== الأعضاء العاديون (1-20) ===== */
		case 1:  return 'عضو مشارك رتبة 1';
		case 2:  return 'عضو مشارك رتبة 2';
		case 3:  return 'عضو مشارك رتبة 3';
		case 4:  return 'عضو مشارك رتبة 4';
		case 5:  return 'عضو مشارك رتبة 5';
		case 6:  return 'عضو مشارك رتبة 6';
		case 7:  return 'عضو مشارك رتبة 7';
		case 8:  return 'عضو مشارك رتبة 8';
		case 9:  return 'عضو مشارك رتبة 9';
		case 10: return 'عضو مشارك رتبة 10';
		case 11: return 'عضو مشارك رتبة 11';
		case 12: return 'عضو مشارك رتبة 12';
		case 13: return 'عضو مشارك رتبة 13';
		case 14: return 'عضو مشارك رتبة 14';
		case 15: return 'عضو مشارك رتبة 15';
		case 16: return 'عضو مشارك رتبة 16';
		case 17: return 'عضو مشارك رتبة 17';
		case 18: return 'عضو مشارك رتبة 18';
		case 19: return 'عضو مشارك رتبة 19';
		case 20: return 'عضو مشارك رتبة 20';

		/* ===== الأعضاء النشطون (21-29) ===== */
		case 21: return 'عضو نشيط رتبة 21';
		case 22: return 'عضو نشيط رتبة 22';
		case 23: return 'عضو نشيط رتبة 23';
		case 24: return 'عضو نشيط رتبة 24';
		case 25: return 'عضو نشيط رتبة 25';
		case 26: return 'عضو نشيط رتبة 26';
		case 27: return 'عضو نشيط رتبة 27';
		case 28: return 'عضو نشيط رتبة 28';
		case 29: return 'عضو نشيط رتبة 29';

		/* ===== الأعضاء الفضيون (30-39) ===== */
		case 30: return 'عضو فضي رتبة 30';
		case 31: return 'عضو فضي رتبة 31';
		case 32: return 'عضو فضي رتبة 32';
		case 33: return 'عضو فضي رتبة 33';
		case 34: return 'عضو فضي رتبة 34';
		case 35: return 'عضو فضي رتبة 35';
		case 36: return 'عضو فضي رتبة 36';
		case 37: return 'عضو فضي رتبة 37';
		case 38: return 'عضو فضي رتبة 38';
		case 39: return 'عضو فضي رتبة 39';

		/* ===== الأعضاء الذهبيون (40-49) ===== */
		case 40: return 'عضو ذهبي رتبة 40';
		case 41: return 'عضو ذهبي رتبة 41';
		case 42: return 'عضو ذهبي رتبة 42';
		case 43: return 'عضو ذهبي رتبة 43';
		case 44: return 'عضو ذهبي رتبة 44';
		case 45: return 'عضو ذهبي رتبة 45';
		case 46: return 'عضو ذهبي رتبة 46';
		case 47: return 'عضو ذهبي رتبة 47';
		case 48: return 'عضو ذهبي رتبة 48';
		case 49: return 'عضو ذهبي رتبة 49';

		/* ===== الأعضاء الماسيون (50-59) ===== */
		case 50: return 'عضو ماسي رتبة 50';
		case 51: return 'عضو ماسي رتبة 51';
		case 52: return 'عضو ماسي رتبة 52';
		case 53: return 'عضو ماسي رتبة 53';
		case 54: return 'عضو ماسي رتبة 54';
		case 55: return 'عضو ماسي رتبة 55';
		case 56: return 'عضو ماسي رتبة 56';
		case 57: return 'عضو ماسي رتبة 57';
		case 58: return 'عضو ماسي رتبة 58';
		case 59: return 'عضو ماسي رتبة 59';

		/* ===== الأعضاء الملكيون (60-65) ===== */
		case 60: return 'عضو ملكي رتبة 60';
		case 61: return 'عضو ملكي رتبة 61';
		case 62: return 'عضو ملكي رتبة 62';
		case 63: return 'عضو ملكي رتبة 63';
		case 64: return 'عضو ملكي رتبة 64';
		case 65: return 'عضو ملكي رتبة 65';

		/* ===== رتب مميزة ===== */
		case 66:
			return 'Premuim';
		case 69:
			return $lang['user_bot'];

		/* ===== فريق الدعم (71-75) ===== */
		case 71: return 'Support 90';
		case 72: return 'Support 91';
		case 73: return 'Support 92';
		case 74: return 'Support 93';
		case 75: return 'Support 94';

		/* ===== الإدارة (77-81) ===== */
		case 77: return 'Moderator';
		case 78: return 'Dirctor';
		case 80: return 'Admin';
		case 81: return 'Super Admin';

		/* ===== المالك (83-90) ===== */
		case 83: return 'Owner';
		case 85: return 'Owner VIP';
		case 90: return 'صاحب الموقع';

		/* ===== مستويات خاصة ===== */
		case 95:
			return 'Fr3on';
		case 100:
			return 'Developer spider';
		case 101:
			return 'Developer';

		default:
			return $lang['user'];
	}
}

 

/* ============================================================
   🏠 رتب الغرف (Room Ranks)
   ============================================================ */
function roomRankList(){
	return array(0, 4, 5, 6, 9);
}

function roomRankTitle($rank){
	global $lang;
	switch($rank){
		case 0: return $lang['user'];
		case 4: return $lang['r_mod'];
		case 5: return $lang['r_admin'];
		case 6: return $lang['r_owner'];
		case 9: return $lang['nobody'];
		default: return $lang['user'];
	}
}

function roomRankIcon($rank){
	switch($rank){
		case 4: return 'room_mod.svg';
		case 5: return 'room_admin.svg';
		case 6: return 'room_owner.svg';
		default: return 'user.svg';
	}
}

 

/* ============================================================
   🟢 حالات المستخدم (Statuses)
   ============================================================ */
function statusList(){
	return array(1, 2, 3, 99);
}

function statusTitle($status){
	global $lang;
	switch($status){
		case 1:  return $lang['online'];
		case 2:  return $lang['away'];
		case 3:  return $lang['busy'];
		case 99: return $lang['invisible'];
		default: return $lang['online'];
	}
}

function statusIcon($status){
	switch($status){
		case 1:  return 'online.svg';
		case 2:  return 'away.svg';
		case 3:  return 'busy.svg';
		case 99: return 'invisible.svg';
		default: return 'online.svg';
	}	
}
?>