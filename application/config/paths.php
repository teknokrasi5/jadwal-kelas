<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Application Paths
|--------------------------------------------------------------------------
|
| Here are the paths to the main folders of your application. Feel free
| to edit them as needed.
|
*/

$system_path = '../../system';
$application_folder = 'application';
$view_folder = '';

/*
|--------------------------------------------------------------------------
| Default Availability
|--------------------------------------------------------------------------
|
| If you need to set a specific folder non-writable for security reasons,
| you can set it here.
|
*/

$assignments = array();
$assignments['system_path'] = realpath($system_path) ?: $system_path;
$assignments['application_folder'] = realpath($application_folder) ?: $application_folder;
$assignments['view_folder'] = realpath($view_folder) ?: $view_folder;

/*
|--------------------------------------------------------------------------
| Composer Auto-Loading
|--------------------------------------------------------------------------
|
| Enabling this setting will tell CodeIgniter to look for a Composer
| package auto-loader file in application/vendor/autoload.php.
|
*/

$assignments['composer_autoload'] = FALSE;

/*
|--------------------------------------------------------------------------
| Security Check
|--------------------------------------------------------------------------
|
| Every now and then, we need to make sure that the paths are correct.
| This function will check to make sure that the paths exist.
|
*/

foreach ($assignments as $key => $value)
{
	if ($key !== 'composer_autoload' && $value !== '' && ! is_dir($value))
	{
		header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
		echo 'Your ' . $key . ' folder path does not appear to be set correctly. Please open the following file and correct this: ' . __FILE__;
		exit(3);
	}
}

/*
|--------------------------------------------------------------------------
| Return Assignments
|--------------------------------------------------------------------------
|
| Now we need to return the paths back to the index.php file so that
| CodeIgniter can use them.
|
*/

return $assignments;