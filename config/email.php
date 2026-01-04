<?php

class Email{

	public $default= array(
        'transport' => 'Smtp',
        'from' => array('teste@byteanalysis.com.br' => 'teste@byteanalysis.com.br'),
        'host' => 'smtp.byteanalysis.com.br',
    		'port' => 587,
        'timeout' => 30,
        'username' => 'teste@byteanalysis.com.br',
        'password' => 'teste@@2017',
        'client' => null,
        'log' => false,
        //'charset' => 'utf-8',
        //'headerCharset' => 'utf-8',
    );

}
?>