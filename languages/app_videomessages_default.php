<?php


$dictionary=array(

'SET_UNSEEN'=>'Set as unseen',
'RECORD_MESSAGE'=>'Record message',
'APP_VIDEOMESSAGES_TITLE'=>'Video Messages',
'APP_VIDEOMESSAGES_LOG_FILE_UPLOADED'=>'File uploaded: %s'
/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
