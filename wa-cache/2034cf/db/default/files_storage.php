<?php
return array (
  'id' => 
  array (
    'type' => 'int',
    'params' => '11',
    'unsigned' => 1,
    'null' => 0,
    'autoincrement' => 1,
  ),
  'create_datetime' => 
  array (
    'type' => 'datetime',
  ),
  'contact_id' => 
  array (
    'type' => 'int',
    'params' => '11',
  ),
  'access_type' => 
  array (
    'type' => 'enum',
    'params' => '\'personal\',\'limited\',\'everyone\'',
  ),
  'name' => 
  array (
    'type' => 'varchar',
    'params' => '255',
  ),
  'source_id' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
    'default' => '0',
  ),
  'count' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
    'default' => '0',
  ),
  'icon' => 
  array (
    'type' => 'varchar',
    'params' => '255',
  ),
);
