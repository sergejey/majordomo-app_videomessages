<?php


$dictionary=array(

'SET_UNSEEN'=>'Позначити як непереглянуте',
'RECORD_MESSAGE'=>'Записати повідомлення',
'APP_VIDEOMESSAGES_TITLE'=>'Відеоповідомлення',
'APP_VIDEOMESSAGES_LOG_FILE_UPLOADED'=>'Файл завантажено: %s'
/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
