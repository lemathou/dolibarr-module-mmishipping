<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'MMI_SHIPPING'=>array('type'=>'separator','enabled'=>1),
	'MMISHIPPING_DF'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMISHIPPING_DF_ENTREPOT'=>array('type'=>'int', 'enabled'=>1, 'default'=>0),
	'SHIPPING_PDF_HIDE_WEIGHT_AND_VOLUME'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'SHIPPING_PDF_HIDE_VOLUME'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_SHIPPING_PREPA_MULTI'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_EXPE_ORDER_LINES_BY_REF'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),

	'MMI_RECEPTION'=>array('type'=>'separator','enabled'=>1),
	'MMI_RECEPTION_SENDER_ADDRESS'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	'STOCK_DISPLAY_WARN_IN_SHIPMENT_ENHANCED'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'STOCK_DISPLAY_WARN_IN_SHIPMENT_ONLY_NEEDED'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	'MMI_SHIPPING_CARRIER'=>array('type'=>'separator', 'enabled'=>1),
	'MMI_SHIPPING_CARRIER_AUTOCALC'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_SHIPPING_CARRIER_SHIPPING_PRODUCT_ID'=>array('type'=>'int', 'enabled'=>1, 'default'=>0),

	'MMI_SHIPPING_PORT'=>array('type'=>'separator', 'enabled'=>1),
	'MMI_SHIPPING_PORT_EDIT'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
