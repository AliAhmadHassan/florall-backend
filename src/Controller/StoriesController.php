<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Model\Entity\Page;
use App\Model\Table\PagesTable;

/**
 * Stories Controller
 *
 * @property \App\Model\Table\StoriesTable $Stories
 */
class StoriesController extends AppController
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
        $stories = $this->paginate($this->Stories);

        $this->set(compact('stories'));
        $this->set('_serialize', ['stories']);
    }

    /**
     * View method
     *
     * @param string|null $id Story id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $story = $this->Stories->get($id, [
            'contain' => ['Pages', 'Publicities']
        ]);

        $this->set('story', $story);
        $this->set('_serialize', ['story']);
    }
    
    public function getMyStories($id = null)
    {
        $stories = $this->Stories->find('all', array(
                    'conditions' => array(
                            'page_id' => $id
                    ),
                    'order' => 'id'
            ));
            
            $this->set(compact('stories'));
            $this->set('_serialize', ['stories']);
    }

    public function getByPageId($id = null)
    {
    	/*$stories = $this->Stories->find('all', array(
    			'conditions' => array(
    					'page_id' => $id
    			),
    			'order' => 'id'
    	));
    	
    	$this->set(compact('stories'));
    	$this->set('_serialize', ['stories']);*/

        $followsController= new FollowsController();
        $myfriends = $followsController->getFriendsInternal($id);

        $allFriends = array();
        
        $allFriends[] = $id;
        
        foreach ($myfriends as $auxfriends){
            $allFriends[] = $auxfriends["id"];
        }
            
        $stories = $this->Stories->find('all', array(
                'limits' => 100,
                'conditions' => array(
                    'page_id IN ' =>$allFriends
                        
                ),
                'group' => 'page_id',
                'order' => 'page_id desc'
        ));
            
            
        $storiesTotal = array();
        
        //user id, page_id, path img, history_id
        foreach ($stories as $auxHistory){
            $history = array();
            $history["id"] = $auxHistory->id;
            $history["page_id"] = $auxHistory->page_id;
            $history["title"] = $auxHistory->title;
            $history["created"] = $auxHistory->created;
            $history["modified"] = $auxHistory->modified;
            
            $page = (new PagesController())->getByPageId_Entity($auxHistory->page_id);
            $user = (new UsersController())->getById_Entity($page->user_id);
            
            $history["user_id"] = $page->user_id;
            $history["user_name"] = $user->name;
            $history["photo_patch"] = $page->photo_patch;
            $storiesTotal[] = $history;
        }

        
        $this->set('storiesTotal', $storiesTotal);
        $this->set('_serialize', ['storiesTotal']);  

    }
    
    public function getByMaxId($id = null)
    {
    	if($id == -1)
    		$id = 9999999999;
    	
    		
    		$stories = $this->Stories->find('all', array(
    				'limits' => 100,
    				'join' =>array(
    						array(
    								'table' => 'pages',
    								'type' => 'INNER',
    								'conditions' => array(
    										'Stories.page_id = pages.id'
    								)
    						),
    						array(
    								'table' => 'follows',
    								'type' => 'INNER',
    								'conditions' => array(
    										'follows.page_id = pages.id'
    								)
    						)
    				),
    				'conditions' => array(
    						'pages.id < ' => $id
    				),
    				'order' => 'pages.id desc'
    		));
    		
    		
    	$storiesTotal = array();
    	
    	//user id, page_id, path img, history_id
    	foreach ($stories as $auxHistory){
    		$history = array();
    		$history["id"] = $auxHistory->id;
    		$history["page_id"] = $auxHistory->page_id;
    		$history["title"] = $auxHistory->title;
    		$history["created"] = $auxHistory->created;
    		$history["modified"] = $auxHistory->modified;
    		
    		$page = (new PagesController())->getByPageId_Entity($auxHistory->page_id);
    		$user = (new UsersController())->getById_Entity($page->user_id);
    		
    		$history["user_id"] = $page->user_id;
    		$history["user_name"] = $user->name;
    		$history["photo_patch"] = $page->photo_patch;
    		$storiesTotal[] = $history;
    	}

    	
    	$this->set('storiesTotal', $storiesTotal);
    	$this->set('_serialize', ['storiesTotal']);  
    }
    
    

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $story = $this->Stories->newEntity();
        if ($this->request->is('post')) {
            $story = $this->Stories->patchEntity($story, $this->request->getData());
            if ($this->Stories->save($story)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $story->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The story has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The story could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Stories->Pages->find('list', ['limit' => 200]);
        $publicities = $this->Stories->Publicities->find('list', ['limit' => 200]);
        $this->set(compact('story', 'pages', 'publicities'));
        $this->set('_serialize', ['story']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Story id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $story = $this->Stories->get($id, [
            'contain' => ['Publicities']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $story = $this->Stories->patchEntity($story, $this->request->getData());
            if ($this->Stories->save($story)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $story->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The story has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The story could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Stories->Pages->find('list', ['limit' => 200]);
        $publicities = $this->Stories->Publicities->find('list', ['limit' => 200]);
        $this->set(compact('story', 'pages', 'publicities'));
        $this->set('_serialize', ['story']);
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
    			$HttpJsonResult['msg'] = 'The story has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The story could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Story id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $story = $this->Stories->get($id);
        if ($this->Stories->delete($story)) {
            $this->Flash->success(__('The story has been deleted.'));
        } else {
            $this->Flash->error(__('The story could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
