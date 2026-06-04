<?php
DEFINE('IN_PAGE', TRUE);
$mod = isset($_GET['mod'])?$_GET['mod']:'index';
$pjax = isset($_GET['_pjax'])?$_GET['_pjax']:'0';
@$m_type = isset($_GET['m_type'])?$_GET['m_type']:'1';//2超级
@$m_id = isset($_GET['m_id'])?$_GET['m_id']:'0';
include("./95dg/95dg.php");
include("./95dg/mod_admin.php");
?>