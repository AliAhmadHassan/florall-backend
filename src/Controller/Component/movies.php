<?php

namespace App\Controller\Component;

class movies{
	function base64_to_file($base64_string, $output_file) {
		// open the output file for writing
		$ifp = fopen( $output_file, 'wb' );
		
		// split the string on commas
		// $data[ 0 ] == "data:image/png;base64"
		// $data[ 1 ] == <actual base64 string>
		$data = explode( ',', $base64_string );
		
		// we could add validation here with ensuring count( $data ) > 1
		fwrite( $ifp, base64_decode( $data[ 1 ] ) );
		
		// clean up the file resource
		fclose( $ifp );
		
		return $output_file;
	}	
	
	function save($base64_string){
		$caminho = 'img/'.md5(uniqid(rand(), true));
		$ext = '.mp4';
		if(in_array(substr($base64_string, 0, strripos($base64_string, ';')), ['data:video/webm'])){
			$ext= '.webm';
		}else if(in_array(substr($base64_string, 0, strripos($base64_string, ";")), ['data:video/mp4'])){
			$ext= '.mp4';
		}
		
		
		$this->base64_to_file($base64_string, $caminho.'.'.$ext);
		
		return $caminho.'.'.$ext;
	}
}