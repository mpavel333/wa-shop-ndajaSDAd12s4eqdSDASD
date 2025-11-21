<?php
return array (
  'id' => 
  array (
    'type' => 'int',
    'params' => '10',
    'unsigned' => 1,
    'null' => 0,
    'autoincrement' => 1,
  ),
  'filter_id' => 
  array (
    'type' => 'int',
    'params' => '10',
    'unsigned' => 1,
    'null' => 0,
  ),
  'rule_type' => 
  array (
    'type' => 'varchar',
    'params' => '255',
    'null' => 0,
  ),
  'rule_params' => 
  array (
    'type' => 'longtext',
  ),
  'rule_group' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
    'default' => '0',
  ),
  'open_interval' => 
  array (
    'type' => 'int',
    'params' => '11',
  ),
);
