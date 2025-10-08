<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| This file specifies which systems should be loaded by default.
|
| In order to keep the framework as light-weight as possible only the
| absolute minimal resources are loaded by default. For example,
| the database is not connected to automatically since no assumption
| is made regarding whether you intend to use it.  This file lets
| you globally define which systems you would like loaded with every
| request.
|
| -------------------------------------------------------------------
| Instructions
| -------------------------------------------------------------------
|
| These are the things you can load automatically:
|
| 1. Libraries
|    An example of a library that could be loaded automatically is the
|    database library. You could load it in your model files and
|    connect to your database automatically.
|
| 2. Helper Files
|    Helpers are utility classes that assist you in performing specific
|    tasks. They aren't classes like libraries, but rather simple
|    functions that can be used globally.
|
| 3. Custom config files
|    Custom config files can be loaded much like the main config file.
|
| 4. Language files
|    Language files can be loaded for every request to internationalize
|    your application.
|
| 5. Models
|    Models are loaded automatically when requested via $this->load->model()
|
*/

$autoload['packages'] = array();

/*
| -------------------------------------------------------------------
|  Auto-load Libraries
| -------------------------------------------------------------------
| These are the classes located in system/libraries/ or your
| application/libraries/ directory, with the addition of the
| 'CI_' prefix.
|
| Prototypes are:
|	$autoload['libraries'] = array('database', 'email', 'session');
*/

$autoload['libraries'] = array('session');

/*
| -------------------------------------------------------------------
|  Auto-load Helper Files
| -------------------------------------------------------------------
| Helpers are simple, procedural functions that assist in performing
| common tasks such as: form, url, html, etc.
|
| Prototypes are:
|	$autoload['helpers'] = array('url', 'form');
*/

$autoload['helpers'] = array('url', 'form', 'html');

/*
| -------------------------------------------------------------------
|  Auto-load Config files
| -------------------------------------------------------------------
| Prototype:
|	$autoload['config'] = array('config1', 'config2');
|
| NOTE: This item is intended for use ONLY if you have created custom
| config files.  Otherwise, leave it blank.
|
*/

$autoload['config'] = array();

/*
| -------------------------------------------------------------------
|  Auto-load Language files
| -------------------------------------------------------------------
| Prototype:
|	$autoload['language'] = array('lang1', 'lang2');
|
| NOTE: Do not include the "_lang" part of your file.  For example
| "codeigniter_lang.php" would be referenced as array('codeigniter');
|
*/

$autoload['language'] = array();

/*
| -------------------------------------------------------------------
|  Auto-load Models
| -------------------------------------------------------------------
| Prototype:
|	$autoload['model'] = array('first_model', 'second_model');
|
| NOTE: Do not include the "_model" part of your file.  For example
| "user_model.php" would be referenced as array('user');
|
*/

$autoload['model'] = array();