<?php


$dictionary=array(

'SET_UNSEEN'=>'Отметить как непросмотренное',
'RECORD_MESSAGE'=>'Записать сообщение',
'APP_VIDEOMESSAGES_TITLE'=>'Видеосообщения',
'APP_VIDEOMESSAGES_LOG_FILE_UPLOADED'=>'Файл загружен: %s'
/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
