<?php

/*
*  wpdpeges_get_path
*
*  This function will return the path to a file within the WP DPE GPS plugin folder
*
*  @type	function
*  @date	14/09/2017
*  @since	1.0
*
*  @param	$path (string) the relative path from the root of the WP DPE GPS plugin folder
*  @return	(string)
*/

function wpdpeges_get_path( $path ) {
	
	return WPDPEGES_PATH . $path;
	
}

/*
*  wpdpeges_include
*
*  This function will include a file
*
*  @type	function
*  @date	14/09/2017
*  @since	1.0
*
*  @param	$file (string)
*  @return	N/A
*/

function wpdpeges_include( $file ) {
	
	$path = wpdpeges_get_path( $file );
	
	if( file_exists($path) ) {
		
		include_once( $path );
		
	}
	
}