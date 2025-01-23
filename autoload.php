<?php
if ( ! function_exists( 'custom_mf_autoloader' ) ) {
	function custom_mf_autoloader( $class_name ) {
		$parent_namespace = 'Custom_MF';
		$classes_subfolder = 'includes';
		if ( false !== strpos( $class_name, $parent_namespace ) ) {
			$classes_dir = realpath( CUSTOM_MF_ABSPATH ) . DIRECTORY_SEPARATOR . $classes_subfolder . DIRECTORY_SEPARATOR;
			$project_namespace = $parent_namespace . '\\';
			$length = strlen( $project_namespace );
			$class_file = substr( $class_name, $length );
			$class_file = str_replace( '_', '-', strtolower( $class_file ) );
			$class_parts = explode( '\\', $class_file );
			$last_index = count( $class_parts ) - 1;
			$class_parts[ $last_index ] = 'class-' . $class_parts[ $last_index ];
			$class_file = implode( DIRECTORY_SEPARATOR, $class_parts ) . '.php';
			$location = $classes_dir . $class_file;
			if ( ! is_file( $location ) ) {
				return;
			}
			require_once $location;
		}
	}
	spl_autoload_register( 'custom_mf_autoloader' );
}
