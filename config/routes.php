<?php
/**
 * Routes configuration
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
use Cake\Core\Plugin;
use Cake\Routing\RouteBuilder;
use Cake\Routing\Router;
use Cake\Routing\Route\DashedRoute;
/**
 * The default class to use for all routes
 *
 * The following route classes are supplied with CakePHP and are appropriate
 * to set as the default:
 *
 * - Route
 * - InflectedRoute
 * - DashedRoute
 *
 * If no call is made to `Router::defaultRouteClass()`, the class used is
 * `Route` (`Cake\Routing\Route\Route`)
 *
 * Note that `Route` does not do any inflections on URLs which will result in
 * inconsistently cased URLs when used with `:plugin`, `:controller` and
 * `:action` markers.
 *
 */
Router::defaultRouteClass(DashedRoute::class);
Router::scope('/Backoffice', function (RouteBuilder $routes) {
	$routes->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
	//$routes->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']);
	$routes->fallbacks(DashedRoute::class);
});
Router::scope('/api', function (RouteBuilder $routes) {
	
	$routes->extensions(['json']);
	
	// Countries
	$routes->connect('/countries/getAll', ['controller' => 'Countries', 'action' => 'index']);
	$routes->connect('/countries/view/:id', ['controller' => 'Countries', 'action' => 'view'], 
			['id' => '\d+', 'pass' => ['id']]);
	
	// States
	$routes->connect('/states/getByCountryId/:countryId', ['controller' => 'states', 'action' => 'getByCountryId'], 
			['countryId' => '\d+', 'pass' => ['countryId']]);
	
	// Cities
	$routes->connect('/cities/getByStateId/:id', ['controller' => 'cities', 'action' => 'getByStateId'],
			['id' => '\d+', 'pass' => ['id']]);
	$routes->connect('/cities/getByName/:stateId/:name', ['controller' => 'cities', 'action' => 'getByName'],
			array('pass' => array('stateId', 'name')));
	// Users
	$routes->connect('/users/getById/:id', ['controller' => 'users', 'action' => 'getById'],
			['id' => '\d+', 'pass' => ['id']]);
	$routes->connect('/users/getByName/:name',  ['controller' => 'users', 'action' => 'getByName'],
			array('pass' => array('name')));
	$routes->connect('/users/getByEMail/:email', ['controller' => 'users', 'action' => 'getByEMail'],
			array('pass' => array('email')));
	$routes->connect('/users/save', ['controller' => 'users', 'action' => 'save']);
	$routes->connect('/users/disable/:id', ['controller' => 'users', 'action' => 'disable'],
			array('pass' => array('id')));
	$routes->connect('/users/login/:userName/:password', ['controller' => 'users', 'action' => 'login'],
			array('pass' => array('userName', 'password')));
	$routes->connect('/users/RecoveryPassword/:id', ['controller' => 'users', 'action' => 'RecoveryPassword'],
			array('pass' => array('id')));
	
	// Contacts
	$routes->connect('/contacts/getByPageId/:id', ['controller' => 'contacts', 'action' => 'getByPageId'], 
			array('pass' => array('id')));
	$routes->connect('/contacts/save', ['controller' => 'contacts', 'action' => 'save']);
	
	// Pages
	$routes->connect('/pages/getByUserId/:id', ['controller' => 'pages', 'action' => 'getByUserId'],
			array('pass' => array('id')));
	$routes->connect('/pages/getByPageId/:id', ['controller' => 'pages', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/pages/getByFollow/:id', ['controller' => 'pages', 'action' => 'getByFollow'],
			array('pass' => array('id')));
	$routes->connect('/pages/save', ['controller' => 'pages', 'action' => 'save']);
	
	// Informations
	$routes->connect('/informations/getByInformationTypeId/:id', ['controller' => 'informations', 'action' => 'getByInformationTypeId'],
			array('pass' => array('id')));
	
	// InformationType
	$routes->connect('/informationTypes/getAll', ['controller' => 'informationTypes', 'action' => 'index']);
	
	// Categories
	$routes->connect('/categories/getById/:id', ['controller' => 'categories', 'action' => 'getById'],
	    ['id' => '\d+', 'pass' => ['id']]);
	$routes->connect('/categories/getAll', ['controller' => 'categories', 'action' => 'index']);
	
	// SubCategories
	$routes->connect('/subCategories/getById/:id', ['controller' => 'subCategories', 'action' => 'getById'],
	    ['id' => '\d+', 'pass' => ['id']]);
	$routes->connect('/subCategories/getByCategoryId/:id', ['controller' => 'subCategories', 'action' => 'getByCategoryId'],
			array('pass' => array('id')));
	
	// Share
	$routes->connect('/shares/getBySubCategoryId/:id', ['controller' => 'shares', 'action' => 'getBySubCategoryId'],
			array('pass' => array('id')));
	$routes->connect('/shares/getBySubCategoryId2/:id', ['controller' => 'shares', 'action' => 'getBySubCategoryId2'],
			array('pass' => array('id')));
	$routes->connect('/shares/disable/:id', ['controller' => 'shares', 'action' => 'disable'],
			array('pass' => array('id')));
	$routes->connect('/shares/save', ['controller' => 'shares', 'action' => 'save']);
	
	// ShareCities
	$routes->connect('/sharesCities/getByCityId/:id', ['controller' => 'sharesCities', 'action' => 'getByCityId'],
			array('pass' => array('id')));
	$routes->connect('/sharesCities/getByShareId/:id', ['controller' => 'sharesCities', 'action' => 'getByShareId'],
			array('pass' => array('id')));
	
	// Flowers
	$routes->connect('/flowers/getByShareId/:id', ['controller' => 'flowers', 'action' => 'getByShareId'],
			array('pass' => array('id')));
	$routes->connect('/flowers/save', ['controller' => 'flowers', 'action' => 'save']);
	
	// Colors
	$routes->connect('/colors/getByflowerId/:id', ['controller' => 'colors', 'action' => 'getByflowerId'],
			array('pass' => array('id')));
	$routes->connect('/colors/save', ['controller' => 'colors', 'action' => 'save']);
	
	// EventTypes
	$routes->connect('/eventTypes/getAll', ['controller' => 'eventTypes', 'action' => 'index']);
	
	// SharesPhotos
	$routes->connect('/sharesPhotos/getByShareId/:id', ['controller' => 'sharesPhotos', 'action' => 'getByShareId'],
			array('pass' => array('id')));
	$routes->connect('/sharesPhotos/save', ['controller' => 'sharesPhotos', 'action' => 'save']);
	
	// Feeds
	$routes->connect('/feeds/save', ['controller' => 'feeds', 'action' => 'save']);
	$routes->connect('/feeds/getFeeds/:id/:pageId', ['controller' => 'feeds', 'action' => 'getFeeds'],
	    array('pass' => array('id', 'pageId')));
	$routes->connect('/feeds/getById/:id', ['controller' => 'feeds', 'action' => 'getById'],
	    array('pass' => array('id')));
	$routes->connect('/feeds/getFeeds', ['controller' => 'feeds', 'action' => 'getFeeds'],
			array('pass' => -1));
	$routes->connect('/feeds/disable/:id', ['controller' => 'feeds', 'action' => 'disable'],
			array('pass' => array('id')));
	
	// LikesFeeds
	$routes->connect('/likesFeeds/getByPageId/:id', ['controller' => 'likesFeeds', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/likesFeeds/getByfeedId/:id', ['controller' => 'likesFeeds', 'action' => 'getByfeedId'],
			array('pass' => array('id')));
	$routes->connect('/likesFeeds/save', ['controller' => 'likesFeeds', 'action' => 'save']);
	$routes->connect('/likesFeeds/disable/:id', ['controller' => 'likesFeeds', 'action' => 'disable'],
			array('pass' => array('id')));
	
	// FeedsControls
	 $routes->connect('/feedsControls/getTable/:qtdRegs/:id', ['controller' => 'feedsControls', 'action' => 'getTable'],
			array('pass' => array('id', 'qtdRegs')));
	
	// CommentsFeeds
	$routes->connect('/commentsFeeds/getByPageId/:id', ['controller' => 'commentsFeeds', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/commentsFeeds/getByFeedId/:id', ['controller' => 'commentsFeeds', 'action' => 'getByFeedId'],
			array('pass' => array('id')));
	$routes->connect('/commentsFeeds/save', ['controller' => 'commentsFeeds', 'action' => 'save']);
	$routes->connect('/commentsFeeds/disable/:id', ['controller' => 'commentsFeeds', 'action' => 'disable'],
			array('pass' => array('id')));
	
	
	// Silences
	$routes->connect('/silences/getByPageId/:id', ['controller' => 'silences', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/silences/save', ['controller' => 'silences', 'action' => 'save']);
	$routes->connect('/silences/delete/:id', ['controller' => 'silences', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Follows
	$routes->connect('/follows/getByPageId/:id', ['controller' => 'follows	', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/follows/getByToAcept/:id', ['controller' => 'follows', 'action' => 'getByToAcept'],
			array('pass' => array('id')));
	$routes->connect('/follows/getFriends/:id', ['controller' => 'follows', 'action' => 'getFriends'],
			array('pass' => array('id')));
	$routes->connect('/follows/countByIAmBeingfollowed/:id', ['controller' => 'follows', 'action' => 'countByIAmBeingfollowed'],
	    array('pass' => array('id')));
	$routes->connect('/follows/countByIAmFollowing/:id', ['controller' => 'follows', 'action' => 'countByIAmFollowing'],
	    array('pass' => array('id')));
	$routes->connect('/follows/save', ['controller' => 'follows', 'action' => 'save']);
	$routes->connect('/follows/delete', ['controller' => 'follows', 'action' => 'delete']);
	
	// UsersOrigem
	$routes->connect('/usersOrigem/getAll', ['controller' => 'usersOrigem', 'action' => 'index']);
	
	// LikesShares
	$routes->connect('/likesShares/getByPageId/:id', ['controller' => 'likesShares', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/likesShares/getByShareId/:id', ['controller' => 'likesShares', 'action' => 'getByShareId'],
			array('pass' => array('id')));
	$routes->connect('/likesShares/save', ['controller' => 'likesShares', 'action' => 'save']);
	$routes->connect('/likesShares/delete/:id', ['controller' => 'likesShares', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// CommentsShares
	$routes->connect('/commentsShares/getByPageId/:id', ['controller' => 'commentsShares', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/commentsShares/getByShareId/:id', ['controller' => 'commentsShares', 'action' => 'getByShareId'],
			array('pass' => array('id')));
	$routes->connect('/commentsShares/save', ['controller' => 'commentsShares', 'action' => 'save']);
	$routes->connect('/commentsShares/delete/:id', ['controller' => 'commentsShares', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Panel
	$routes->connect('/panels/getByPageId/:id', ['controller' => 'panels', 'action' => 'getByPageId'],
			array('pass' => array('id')));

	$routes->connect('/panels/getById/:id', ['controller' => 'panels', 'action' => 'getById'],
			array('pass' => array('id')));

	$routes->connect('/panels/getByPanelTopicId/:id', ['controller' => 'panels', 'action' => 'getByPanelTopicId'],
			array('pass' => array('id')));
	$routes->connect('/panels/save', ['controller' => 'panels', 'action' => 'save']);
	$routes->connect('/panels/disable/:id', ['controller' => 'panels', 'action' => 'disable'],
			array('pass' => array('id')));
	
	// PanelTopics
	$routes->connect('/panelTopics/getByPageId/:id', ['controller' => 'panelTopics', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/panelTopics/save', ['controller' => 'panelTopics', 'action' => 'save']);
	$routes->connect('/panelTopics/disable/:id', ['controller' => 'panelTopics', 'action' => 'disable'],
			array('pass' => array('id')));
	
	// PanelPhotos
	$routes->connect('/panelPhotos/getByPageId/:id', ['controller' => 'panelPhotos', 'action' => 'getByPageId'],
			array('pass' => array('id')));

	$routes->connect('/panelPhotos/getByPanelId/:id', ['controller' => 'panelPhotos', 'action' => 'getByPanelId'],
			array('pass' => array('id')));

	$routes->connect('/panelPhotos/save', ['controller' => 'panelPhotos', 'action' => 'save']);
	$routes->connect('/panelPhotos/delete/:id', ['controller' => 'panelPhotos', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// LikesPanels
	$routes->connect('/likesPanels/getByPageId/:id', ['controller' => 'likesPanels', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/likesPanels/getByPanelId/:id', ['controller' => 'likesPanels', 'action' => 'getByPanelId'],
			array('pass' => array('id')));
	$routes->connect('/likesPanels/save', ['controller' => 'likesPanels', 'action' => 'save']);
	$routes->connect('/likesPanels/delete/:id', ['controller' => 'likesPanels', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// LikesPanelsPhotos
	$routes->connect('/likesPanelPhotos/getByPageId/:id', ['controller' => 'likesPanelPhotos', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/likesPanelPhotos/getByPanelPhotoId/:id', ['controller' => 'likesPanelPhotos', 'action' => 'getByPanelPhotoId'],
			array('pass' => array('id')));
	$routes->connect('/likesPanelPhotos/save', ['controller' => 'likesPanelPhotos', 'action' => 'save']);
	$routes->connect('/likesPanelPhotos/delete/:id', ['controller' => 'likesPanelPhotos', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Invites
	$routes->connect('/invites/getByPageId/:id', ['controller' => 'invites', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/invites/getInvitesToSend/:id', ['controller' => 'invites', 'action' => 'getInvitesToSend'],
			array('pass' => array('id')));
	$routes->connect('/invites/save', ['controller' => 'invites', 'action' => 'save']);
	$routes->connect('/invites/delete/:id', ['controller' => 'invites', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Stories
	$routes->connect('/stories/getByPageId/:id', ['controller' => 'stories', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/stories/getByMaxId/:id', ['controller' => 'stories', 'action' => 'getByMaxId'],
			array('pass' => array('id')));
	
	
	$routes->connect('/stories/save', ['controller' => 'stories', 'action' => 'save']);
	$routes->connect('/stories/delete/:id', ['controller' => 'stories', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// History_Movies
	$routes->connect('/historyMovies/getByHistoryId/:id', ['controller' => 'historyMovies', 'action' => 'getByHistoryId'],
			array('pass' => array('id')));
	$routes->connect('/historyMovies/save', ['controller' => 'historyMovies', 'action' => 'save']);
	$routes->connect('/historyMovies/delete/:id', ['controller' => 'historyMovies', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Complaints
	$routes->connect('/complaints/getByPageId/:id', ['controller' => 'complaints', 'action' => 'getByPageId'],
			array('pass' => array('id')));
	$routes->connect('/complaints/getByFeedId/:id', ['controller' => 'complaints', 'action' => 'getByFeedId'],
			array('pass' => array('id')));
	$routes->connect('/complaints/save', ['controller' => 'complaints', 'action' => 'save']);
	$routes->connect('/complaints/delete/:id', ['controller' => 'complaints', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// Activities
	$routes->connect('/activities/getByPageIdNotVisualized/:id', ['controller' => 'activities', 'action' => 'getByPageIdNotVisualized'],
			array('pass' => array('id')));
	$routes->connect('/activities/getByPageId/:id', ['controller' => 'activities', 'action' => 'getByPageId'],
	    array('pass' => array('id')));
	$routes->connect('/activities/getByActivitiesTypeId/:id', ['controller' => 'activities', 'action' => 'getByActivitiesTypeId'],
			array('pass' => array('id')));
	$routes->connect('/activities/getByUserOfId/:id', ['controller' => 'activities', 'action' => 'getByUserOfId'],
			array('pass' => array('id')));
	$routes->connect('/activities/getByUserOfIdNotVisualized/:id', ['controller' => 'activities', 'action' => 'getByUserOfIdNotVisualized'],
	    array('pass' => array('id')));
	$routes->connect('/activities/save', ['controller' => 'activities', 'action' => 'save']);
	$routes->connect('/activities/delete/:id', ['controller' => 'activities', 'action' => 'delete'],
			array('pass' => array('id')));
	
	// ActivitiesTypes
	$routes->connect('/activitiesTypes/getAll', ['controller' => 'activitiesTypes', 'action' => 'index']);

	// searches
	$routes->connect('/searches/getSearche/:id', ['controller' => 'searches', 'action' => 'getSearche'],
			array('pass' => array('id')));
	
	// LandpageContacts
	$routes->connect('/landpageContacts/add',
			['controller' => 'landpageContacts', 'action' => 'add']);
	
	$routes->fallbacks(DashedRoute::class);
	
});
/**
 * Load all plugin routes.  See the Plugin documentation on
 * how to customize the loading of plugin routes.
 */
Plugin::routes();