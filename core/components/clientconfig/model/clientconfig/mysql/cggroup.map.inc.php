<?php
$xpdo_meta_map['cgGroup']= array (
  'package' => 'clientconfig',
  'version' => '1.1',
  'table' => 'clientconfig_group',
  'extends' => 'xPDOSimpleObject',
  'fields' => 
  array (
    'label' => '',
    'description' => '0',
    'sortorder' => 0,
    'parent' => 0,
  ),
  'fieldMeta' => 
  array (
    'label' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '75',
      'phptype' => 'string',
      'null' => false,
      'default' => '',
    ),
    'description' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
      'default' => '0',
    ),
    'sortorder' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => false,
      'default' => 0,
    ),
    'parent' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => false,
      'default' => 0,
    ),
  ),
  'aggregates' => 
  array (
    'Parent' => 
    array (
      'class' => 'cgGroup',
      'cardinality' => 'one',
      'local' => 'parent',
      'foreign' => 'id',
      'owner' => 'foreign',
    ),
    'Children' => 
    array (
      'class' => 'cgGroup',
      'cardinality' => 'many',
      'local' => 'id',
      'foreign' => 'parent',
      'owner' => 'local',
    ),
    'Settings' => 
    array (
      'class' => 'cgSetting',
      'cardinality' => 'many',
      'local' => 'id',
      'foreign' => 'group',
      'owner' => 'local',
    ),
  ),
);
