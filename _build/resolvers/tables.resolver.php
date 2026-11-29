<?php
/* @var modX $modx */

if ($object->xpdo) {
    switch ($options[xPDOTransport::PACKAGE_ACTION]) {
        case xPDOTransport::ACTION_UPGRADE:
        case xPDOTransport::ACTION_INSTALL:
            $modx =& $object->xpdo;

            $modelPath = $modx->getOption('clientconfig.core_path',null,$modx->getOption('core_path').'components/clientconfig/').'model/';
            $modx->addPackage('clientconfig',$modelPath);
            $manager = $modx->getManager();
            $loglevel = $modx->setLogLevel(modX::LOG_LEVEL_ERROR);

            $objects = array(
                'cgSetting',
                'cgGroup',
                'cgContextValue',
            );
            foreach ($objects as $obj) {
                $manager->createObjectContainer($obj);
            }

            // Don't show errors for adding/altering either
            $modx->setLogLevel(modX::LOG_LEVEL_FATAL);

            $manager->addField('cgSetting', 'sortorder');
            $manager->addField('cgGroup', 'sortorder');
            $manager->addField('cgGroup', 'parent');

            $manager->alterField('cgSetting', 'value', array());
            $manager->alterField('cgSetting', 'default', array());
            $manager->alterField('cgSetting', 'options', array());
            $manager->alterField('cgSetting', 'description', array());
            $manager->alterField('cgGroup', 'description', array());

            $manager->addField('cgSetting', 'source');
            $manager->addField('cgSetting', 'process_options');

            $modx->setLogLevel($loglevel);
        break;
    }

}
return true;

