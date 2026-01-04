<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Plugin;
use Cake\Datasource\ConnectionManager;
use Cake\Error\Debugger;
use Cake\Network\Exception\NotFoundException;

$this->layout = false;

if (!Configure::read('debug')):
    throw new NotFoundException('Please replace src/Template/Home/home.ctp with your own version.');
endif;

$cakeDescription = 'CakePHP: the rapid development PHP framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $cakeDescription ?>
    </title>

    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css('base.css') ?>
    <?= $this->Html->css('cake.css') ?>
    <?= $this->Html->css('home.css') ?>
    <link href="https://fonts.googleapis.com/css?family=Raleway:500i|Roboto:300,400,700|Roboto+Mono" rel="stylesheet">
</head>
<body class="home">

<header class="row">
    <div class="header-image"><?= $this->Html->image('cake.logo.svg') ?></div>
    <div class="header-title">
        <h1>Welcome to CakePHP <?= Configure::version() ?> Red Velvet. Build fast. Grow solid.</h1>
    </div>
</header>

<div class="row">
    <div class="columns large-12">
        <div class="ctp-warning alert text-center">
            <p>Please be aware that this page will not be shown if you turn off debug mode unless you replace src/Template/Pages/home.ctp with your own version.</p>
        </div>
        <div id="url-rewriting-warning" class="alert url-rewriting">
            <ul>
                <li class="bullet problem">
                    URL rewriting is not properly configured on your server.<br />
                    1) <a target="_blank" href="http://book.cakephp.org/3.0/en/installation.html#url-rewriting">Help me configure it</a><br />
                    2) <a target="_blank" href="http://book.cakephp.org/3.0/en/development/configuration.html#general-configuration">I don't / can't use URL rewriting</a>
                </li>
            </ul>
        </div>
        <?php Debugger::checkSecurityKeys(); ?>
    </div>
</div>

<div class="row">
    <div class="columns large-6">
        <h4>Environment</h4>
        <ul>
        <?php if (version_compare(PHP_VERSION, '5.6.0', '>=')): ?>
            <li class="bullet success">Your version of PHP is 5.6.0 or higher (detected <?= PHP_VERSION ?>).</li>
        <?php else: ?>
            <li class="bullet problem">Your version of PHP is too low. You need PHP 5.6.0 or higher to use CakePHP (detected <?= PHP_VERSION ?>).</li>
        <?php endif; ?>

        <?php if (extension_loaded('mbstring')): ?>
            <li class="bullet success">Your version of PHP has the mbstring extension loaded.</li>
        <?php else: ?>
            <li class="bullet problem">Your version of PHP does NOT have the mbstring extension loaded.</li>;
        <?php endif; ?>

        <?php if (extension_loaded('openssl')): ?>
            <li class="bullet success">Your version of PHP has the openssl extension loaded.</li>
        <?php elseif (extension_loaded('mcrypt')): ?>
            <li class="bullet success">Your version of PHP has the mcrypt extension loaded.</li>
        <?php else: ?>
            <li class="bullet problem">Your version of PHP does NOT have the openssl or mcrypt extension loaded.</li>
        <?php endif; ?>

        <?php if (extension_loaded('intl')): ?>
            <li class="bullet success">Your version of PHP has the intl extension loaded.</li>
        <?php else: ?>
            <li class="bullet problem">Your version of PHP does NOT have the intl extension loaded.</li>
        <?php endif; ?>
        </ul>
    </div>
    <div class="columns large-6">
        <h4>Filesystem</h4>
        <ul>
        <?php if (is_writable(TMP)): ?>
            <li class="bullet success">Your tmp directory is writable.</li>
        <?php else: ?>
            <li class="bullet problem">Your tmp directory is NOT writable.</li>
        <?php endif; ?>

        <?php if (is_writable(LOGS)): ?>
            <li class="bullet success">Your logs directory is writable.</li>
        <?php else: ?>
            <li class="bullet problem">Your logs directory is NOT writable.</li>
        <?php endif; ?>

        <?php $settings = Cache::config('_cake_core_'); ?>
        <?php if (!empty($settings)): ?>
            <li class="bullet success">The <em><?= $settings['className'] ?>Engine</em> is being used for core caching. To change the config edit config/app.php</li>
        <?php else: ?>
            <li class="bullet problem">Your cache is NOT working. Please check the settings in config/app.php</li>
        <?php endif; ?>
        </ul>
    </div>
    <hr />
</div>

<div class="row">
    <div class="columns large-6">
        <h4>Database</h4>
        <?php
        try {
            $connection = ConnectionManager::get('default');
            $connected = $connection->connect();
        } catch (Exception $connectionError) {
            $connected = false;
            $errorMsg = $connectionError->getMessage();
            if (method_exists($connectionError, 'getAttributes')):
                $attributes = $connectionError->getAttributes();
                if (isset($errorMsg['message'])):
                    $errorMsg .= '<br />' . $attributes['message'];
                endif;
            endif;
        }
        ?>
        <ul>
        <?php if ($connected): ?>
            <li class="bullet success">CakePHP is able to connect to the database.</li>
        <?php else: ?>
            <li class="bullet problem">CakePHP is NOT able to connect to the database.<br /><?= $errorMsg ?></li>
        <?php endif; ?>
        </ul>
    </div>
    <div class="columns large-6">
        <h4>DebugKit</h4>
        <ul>
        <?php if (Plugin::loaded('DebugKit')): ?>
            <li class="bullet success">DebugKit is loaded.</li>
        <?php else: ?>
            <li class="bullet problem">DebugKit is NOT loaded. You need to either install pdo_sqlite, or define the "debug_kit" connection name.</li>
        <?php endif; ?>
        </ul>
    </div>
    <hr />
</div>

<div class="row">
    <div class="columns large-6">
        <h3>Editing this Pages</h3>
        <ul>
            <li><?= $this->Html->link(__('activities'), ['controller' => 'activities', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('activities_types'), ['controller' => 'activities_types', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('adverts'), ['controller' => 'adverts', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('categories'), ['controller' => 'categories', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('cities'), ['controller' => 'cities', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('colors'), ['controller' => 'colors', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('comments_feeds'), ['controller' => 'comments_feeds', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('comments_shares'), ['controller' => 'comments_shares', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('complaints'), ['controller' => 'complaints', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('contacts'), ['controller' => 'contacts', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('countries'), ['controller' => 'countries', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('event_types'), ['controller' => 'event_types', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds'), ['controller' => 'feeds', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_controls'), ['controller' => 'feeds_controls', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_four_days'), ['controller' => 'feeds_four_days', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_three_days'), ['controller' => 'feeds_three_days', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_today'), ['controller' => 'feeds_today', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_two_days'), ['controller' => 'feeds_two_days', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('feeds_yesterday'), ['controller' => 'feeds_yesterday', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('flowers'), ['controller' => 'flowers', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('follows'), ['controller' => 'follows', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('history_movies'), ['controller' => 'history_movies', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('information_types'), ['controller' => 'information_types', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('informations'), ['controller' => 'informations', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('invites'), ['controller' => 'invites', 'action' => 'index']) ?> </li>
            
        </ul>
    </div>
    <div class="columns large-6">
        <h3></h3>
        <ul>
<li><?= $this->Html->link(__('landpage_contacts'), ['controller' => 'landpage_contacts', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('likes_feeds'), ['controller' => 'likes_feeds', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('likes_panel_photos'), ['controller' => 'likes_panel_photos', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('likes_panels'), ['controller' => 'likes_panels', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('likes_shares'), ['controller' => 'likes_shares', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('pages'), ['controller' => 'pages', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('panel_photos'), ['controller' => 'panel_photos', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('panel_topics'), ['controller' => 'panel_topics', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('panels'), ['controller' => 'panels', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('publicities'), ['controller' => 'publicities', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('publicities_adverts'), ['controller' => 'publicities_adverts', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('publicities_feeds'), ['controller' => 'publicities_feeds', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('publicities_shares'), ['controller' => 'publicities_shares', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('publicities_stories'), ['controller' => 'publicities_stories', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('searches'), ['controller' => 'searches', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('shares'), ['controller' => 'shares', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('shares_cities'), ['controller' => 'shares_cities', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('shares_photos'), ['controller' => 'shares_photos', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('silences'), ['controller' => 'silences', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('states'), ['controller' => 'states', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('stories'), ['controller' => 'stories', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('sub_categories'), ['controller' => 'sub_categories', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('users'), ['controller' => 'users', 'action' => 'index']) ?> </li>
<li><?= $this->Html->link(__('users_origem'), ['controller' => 'users_origem', 'action' => 'index']) ?> </li>
        </ul>
        <p>
    </div>
</div>

</body>
</html>
