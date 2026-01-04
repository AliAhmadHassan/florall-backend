<?php

namespace App\Controller\Component;

class images{
	function base64_to_jpeg($base64_string, $output_file) {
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
	
	function resize_image($file, $w, $h, $crop=FALSE) {
		list($width, $height) = getimagesize($file);
		$r = $width / $height;
		if ($crop) {
			if ($width > $height) {
				$width = ceil($width-($width*abs($r-$w/$h)));
			} else {
				$height = ceil($height-($height*abs($r-$w/$h)));
			}
			$newwidth = $w;
			$newheight = $h;
		} else {
			if ($w/$h > $r) {
				$newwidth = $h*$r;
				$newheight = $h;
			} else {
				$newheight = $w/$r;
				$newwidth = $w;
			}
		}
		$src = imagecreatefromjpeg($file);
		$dst = imagecreatetruecolor($newwidth, $newheight);
		imagecopyresampled($dst, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
		
		return $dst;
	}
	
	function save($base64_string){
		$caminho = 'img/'.md5(uniqid(rand(), true));
		$ext = '.jpg';
		
		if(in_array(substr($base64_string, 0, strripos($base64_string, ';')), ['data:image/jpeg'])){
			$ext= '.jpg';
		}else if(in_array(substr($base64_string, 0, strripos($base64_string, ";")), ['data:image/png'])){
			$ext= '.png';
		}
		
		
		$this->base64_to_jpeg($base64_string, $caminho.'_original_'.$ext);

		$img = $this->resize_image($caminho.'_original_'.$ext, 1024, 1024);
		imagejpeg($img, $caminho.'_grande_'.$ext);
		
		$img = $this->resize_image($caminho.'_original_'.$ext, 512, 512);		
		imagejpeg($img, $caminho.'_medio_'.$ext);
		
		$img = $this->resize_image($caminho.'_original_'.$ext, 256, 256);
		imagejpeg($img, $caminho.'_pequeno_'.$ext);
		
		$img = $this->resize_image($caminho.'_original_'.$ext, 64, 64);
		imagejpeg($img, $caminho.'_perfil_'.$ext);
		
		
		
		return $caminho.'_{0}_'.$ext;
	}
}