<?php
function giftContentSendedOk($gift, $from, $to) {
	$content = '<font color="green"><font color="red"><b>' . $from . '</font></b> ارسل ' . $gift . ' الى <font color="red"><b>' . $to .  '</b> </font>  </font>';
	return $content;
}
function renderGiftImageLoadedOk($i){
	global $data;
	return '<img src="addons/gifts/files/gift/' . $i . '" class="gifts_chat"/>';
}
function renderGift($gift){
	switch($gift){
		case 1:
			return renderGiftImageLoadedOk('1.gif');
		case 2:
			return renderGiftImageLoadedOk('2.gif');
		case 3:
			return renderGiftImageLoadedOk('3.gif');
		case 4:
			return renderGiftImageLoadedOk('4.gif');
		case 5:
			return renderGiftImageLoadedOk('5.gif');
		case 6:
			return renderGiftImageLoadedOk('6.gif');
		case 7:
			return renderGiftImageLoadedOk('7.gif');
		case 8:
			return renderGiftImageLoadedOk('8.gif');
		case 9:
			return renderGiftImageLoadedOk('9.gif');
		case 10:
			return renderGiftImageLoadedOk('10.png');
		case 11:
			return renderGiftImageLoadedOk('11.gif');
		case 12:
			return renderGiftImageLoadedOk('12.png');
		case 13:
			return renderGiftImageLoadedOk('13.png');
		case 14:
			return renderGiftImageLoadedOk('14.gif');
		case 15:
			return renderGiftImageLoadedOk('15.png');
		case 16:
			return renderGiftImageLoadedOk('16.png');
		case 17:
			return renderGiftImageLoadedOk('17.png');
		case 18:
			return renderGiftImageLoadedOk('18.png');
		case 19:
			return renderGiftImageLoadedOk('19.png');
		case 20:
			return renderGiftImageLoadedOk('20.png');
		case 21:
			return renderGiftImageLoadedOk('21.png');
		case 22:
			return renderGiftImageLoadedOk('22.png');
		case 23:
			return renderGiftImageLoadedOk('23.png');
		case 24:
			return renderGiftImageLoadedOk('24.png');
		default:
			return '';	
	}
}
?>