<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Controller\FeedsTodayController;
use App\Model\Entity\Feed;
use App\Model\Entity\FeedsControl;
use App\Controller\Component\images;
use PhpParser\Node\Expr\Array_;
use App\Model\Entity\LikesFeed;

/**
 * Feeds Controller
 *
 * @property \App\Model\Table\FeedsTable $Feeds
 */
class FeedsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        
        $this->paginate = [
            'contain' => ['Pages']
        ];
        $feeds = $this->paginate($this->Feeds);

        $this->set(compact('feeds'));
        $this->set('_serialize', ['feeds']);
    }

    /**
     * View method
     *
     * @param string|null $id Feed id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feed = $this->Feeds->get($id, [
            'contain' => ['Pages', 'CommentsFeeds', 'Complaints', 'FeedsFourDays', 'FeedsThreeDays', 'FeedsToday', 'FeedsTwoDays', 'FeedsYesterday', 'LikesFeeds', 'PublicitiesFeeds']
        ]);

        $this->set('feed', $feed);
        $this->set('_serialize', ['feed']);
    }
    
    public function viewfeed($id = null)
    {
        $feed = $this->Feeds->get($id, [
            'contain' => ['Pages', 'CommentsFeeds', 'Complaints', 'FeedsFourDays', 'FeedsThreeDays', 'FeedsToday', 'FeedsTwoDays', 'FeedsYesterday', 'LikesFeeds', 'PublicitiesFeeds']
        ]);
        
        $this->set('feed', $feed);
        $this->set('_serialize', ['feed']);
    }
    
    public function getById($id = null)
    {
        $feedAux = $this->Feeds->get($id);
        
        $feed = array();
        $feed["id"] = $feedAux->id;
        $feed["page_id"] = $feedAux->page_id;
        $feed["title"] = $feedAux->title;
        $feed["file_patch"] = $feedAux->file_patch;
        $feed["active"] = $feedAux->active;
        $feed["created"] = $feedAux->created;
        $feed["modified"] = $feedAux->modified;
        
        $page = (new PagesController())->getByPageId_Entity($feedAux->page_id);
        $user = (new UsersController())->getById_Entity($page->user_id);
        
        $feed["name"] = $page->name;
        $feed["perfilPath"] = $page->photo_patch;
        
        $feed["qtdLikes"] = (new LikesFeedsController())->getByCountFeedId($feedAux->id);
        $feed["qtdComments"] = (new CommentsFeedsController())->getByCountFeedId($feedAux->id);
        
        $feedsTotal = array();
        $feedsTotal[] = $feed;
        $ultimoId = $feedAux->id;
        
        
        $this->set('feed', $feedsTotal);
        $this->set('_serialize', ['feed']);
    }

    public function getFeeds($id = null, $page_id = null){
    	$feedsTotal = array();
    	
    	$limit = 10;
    	$limitAux = $limit;
    	$ultimoId = $id;
    	
    	// Controle para saber quais tabelas deve percorrer.
    	//$FeedsControls = (new FeedsControlsController())->getTable($id, $limit);
    	
    	// Loop para varrer as tabelas diarias (today, yesterday, twoDays, ThreeDays, fourDays)
    	for ($i=1; $i<=5;$i++)
    	{
    		$nomaTabela = 'feeds_';
    		
    		switch ($i){
    			case 1: $nomaTabela = $nomaTabela.'today';
    					break;
    			case 2: $nomaTabela = $nomaTabela.'yesterday';
    					break;
    			case 3: $nomaTabela = $nomaTabela.'two_days';
    					break;
    			case 4: $nomaTabela = $nomaTabela.'three_days';
    					break;
    			case 5: $nomaTabela = $nomaTabela.'four_days';
    				break;
    			
    		}
    			
    		$feeds = $this->Feeds->find('all', array(
	    		'limit' => $limit,
	    		'join' => array(
	    				array(
	    						'table' => $nomaTabela,
	    						'type' => 'INNER',
	    						'conditions' => array(
	    								$nomaTabela.'.feed_id = Feeds.id'
	    						)
	    				),
    	    		    array(
    	    		        'table' => 'follows',
    	    		        'type' => 'LEFT',
    	    		        'conditions' => array(
    	    		            'follows.follows_id = Feeds.page_id',
    	    		            'follows.Accepted = 1',
    	    		            '(follows.page_id = '.$page_id.'  or follows.follows_id ='.$page_id.')'
    	    		        )
    	    		    )
	    	), 
	    		'conditions' => array(
                        'Feeds.page_id = ' => $page_id,
	    				'Feeds.id < ' => $id,
	    				'Feeds.Active = 1'
	    		),
                'group' => 'Feeds.id',  
	    		'order'=>'Feeds.id desc'
	    	));
    		
    		foreach ($feeds as $feedAux){
    			$feed = array();
    			$feed["id"] = $feedAux->id;
    			$feed["page_id"] = $feedAux->page_id;
    			$feed["title"] = $feedAux->title;
    			$feed["file_patch"] = $feedAux->file_patch;
    			$feed["active"] = $feedAux->active;
    			$feed["created"] = $feedAux->created;
    			$feed["modified"] = $feedAux->modified;
    			
    			$page = (new PagesController())->getByPageId_Entity($feedAux->page_id);
    			$user = (new UsersController())->getById_Entity($page->user_id);
    			
    			$feed["name"] = $page->name;
    			$feed["perfilPath"] = $page->photo_patch;

    			$feed["qtdLikes"] = (new LikesFeedsController())->getByCountFeedId($feedAux->id);
    			$feed["qtdComments"] = (new CommentsFeedsController())->getByCountFeedId($feedAux->id);
    			if($feedAux->commentId != 0)
    			 $feed["comment"] = (new CommentsFeedsController())->returnById($feedAux->commentId);
    			
    			$feedsTotal[] = $feed;
    			$ultimoId = $feedAux->id;
    		}
    		
    		$limit = $limitAux - count($feedsTotal);
    			
    		if ($limit <= 0)
    			break;
    	}

    	// Carregar com a tabela Feeds
    	if($limit > 0){
    		$feeds = $this->Feeds->find('all', array(
    				'limit' => $limit,
    		    'join' => array(
    		        array(
    		            'table' => $nomaTabela,
    		            'type' => 'INNER',
    		            'conditions' => array(
    		                $nomaTabela.'.feed_id = Feeds.id'
    		            )
    		        ),
    		        array(
    		            'table' => 'follows',
    		            'type' => 'INNER',
    		            'conditions' => array(
    		                'follows.follows_id = Feeds.page_id',
    		                'follows.Accepted = 1',
    		                'follows.page_id = '.$page_id
    		            )
    		        )
    		    ), 
    				'conditions' => array(
    				    'Feeds.id < ' => $id,
    				    'Feeds.Active = 1'
    				),
    				'order' => 'Feeds.id desc'
    		));
    		
    		foreach ($feeds as $feedAux){
    			$feed = array();
    			$feed["id"] = $feedAux->id;
    			$feed["page_id"] = $feedAux->page_id;
    			$feed["title"] = $feedAux->title;
    			$feed["file_patch"] = $feedAux->file_patch;
    			$feed["active"] = $feedAux->active;
    			$feed["created"] = $feedAux->created;
    			$feed["modified"] = $feedAux->modified;
    			$page = (new PagesController())->getByPageId_Entity($feedAux->page_id);
    			$user = (new UsersController())->getById($page->user_id);
    			
    			$feed["name"] = $page->name;
    			$feed["perfilPath"] = $page->photo_patch;
    			
    			if($feedAux->commentId != 0)
    			 $feed["comment"] = (new CommentsFeedsController())->returnById($feedAux->commentId);
    			
    			$feed["qtdLikes"] = (new LikesFeedsController())->getByCountFeedId($feedAux->id);
    			$feed["qtdComments"] = (new CommentsFeedsController())->getByCountFeedId($feedAux->id);
    			
    			$feedsTotal[] = $feed;
    		}
    	}
    		
    	
    	$this->set('feed', $feedsTotal);
    	$this->set('_serialize', ['feed']);    	
    }
    
    public function updateComments($id = null, $commentId = null){
        $feed = $this->Feeds->get($id);
        $feed->commentId = $commentId;
        $this->Feeds->save($feed);
    }
    
    
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feed = $this->Feeds->newEntity();
        if ($this->request->is('post')) {
            $feed = $this->Feeds->patchEntity($feed, $this->request->getData());
            
            if($feed->file_patch != "")
            	$feed->file_patch = (new images())->save($feed->file_patch);
            
            if ($this->Feeds->save($feed)) {
            	
            	$feedsTodayController = new FeedsTodayController();
            	$feedsTodayController->addWithFeedPage($feed->id, $feed->page_id);
            	
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $feed->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Feeds->Pages->find('list', ['limit' => 200]);
        $this->set(compact('feed', 'pages'));
        $this->set('_serialize', ['feed']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feed id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feed = $this->Feeds->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feed = $this->Feeds->patchEntity($feed, $this->request->getData());
            if ($this->Feeds->save($feed)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $feed->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Feeds->Pages->find('list', ['limit' => 200]);
        $this->set(compact('feed', 'pages'));
        $this->set('_serialize', ['feed']);
    }
    
    public function save()
    {
    	$HttpJsonResult = array();
    	if ($this->request->is(['patch', 'post', 'put'])) {
    		$id = $this->request->getData()['id'];
    		
    		if($id> 0){
    			$this->edit($id);
    		}
    		else{
    			$this->add();
    		}
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The feed has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The feed could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    public function disable($id){
    	$HttpJsonResult= array();
    	$feed= $this->Feeds->get($id, [
    			'contain' => []
    	]);
    	
    	$feed->active = false;
    	if ($this->Feeds->save($feed)) {
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The feed has been saved.';
    		$HttpJsonResult['pk'] = $id;
    	}
    	else
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The feed could not be saved. Please, try again.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    /**
     * Delete method
     *
     * @param string|null $id Feed id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feed = $this->Feeds->get($id);
        if ($this->Feeds->delete($feed)) {
            $this->Flash->success(__('The feed has been deleted.'));
        } else {
            $this->Flash->error(__('The feed could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
