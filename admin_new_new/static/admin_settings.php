<?php
include($document_root.$adminSetPath."routines/adminFunctions.php");
include($document_root.$adminSetPath."routines/menuTree.php");
//	$allMenu=getAllRecords("SELECT id_item,g_parentid,g_name,g_type,g_accessCode,g_position,g_visible,g_link,g_hglightAccessCode,g_counterName FROM menu_groups WHERE g_parentid>=0 and g_visible='Y' ORDER BY g_parentid,g_position ASC;");
//	$adminMenuTree=buildTreeMenu($allMenu,0,"",true);
include($document_root."routines/filesUploadSizes.php");
