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
    'null' => 0,
  ),
  'access_type' => 
  array (
    'type' => 'enum',
    'params' => '\'personal\',\'shared\'',
    'null' => 0,
    'default' => 'personal',
  ),
  'name' => 
  array (
    'type' => 'varchar',
    'params' => '255',
    'null' => 0,
  ),
  'conditions' => 
  array (
    'type' => 'text',
  ),
  'icon' => 
  array (
    'type' => 'varchar',
    'params' => '255',
    'null' => 0,
  ),
);
