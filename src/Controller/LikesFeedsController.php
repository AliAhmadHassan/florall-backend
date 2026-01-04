<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;

/**
 * LikesFeeds Controller
 *
 * @property \App\Model\Table\LikesFeedsTable $LikesFeeds
 */
class LikesFeedsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Feeds']
        ];
        $likesFeeds = $this->paginate($this->LikesFeeds);

        $this->set(compact('likesFeeds'));
        $this->set('_serialize', ['likesFeeds']);
    }

    /**
     * View method
     *
     * @param string|null $id Likes Feed id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $likesFeed = $this->LikesFeeds->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('likesFeed', $likesFeed);
        $this->set('_serialize', ['likesFeed']);
    }

    public function getByPageId($id = null)
    {
    	$likesFeeds= $this->LikesFeeds->find('all', array(
    			'conditions' => ['page_id' => $id]
    	));
    	
    	$this->set(compact('likesFeeds'));
    	$this->set('_serialize', ['likesFeeds']);
    }
    
    public function getByFeedId($id = null)
    {
    	$likesFeeds= $this->LikesFeeds->find('all', array(
    			'conditions' => ['feed_id' => $id]
    	));
    	

    		$this->set(compact('likesFeeds'));
    		$this->set('_serialize', ['likesFeeds']);

    }
    
    public function getByCountFeedId($id = null)
    {
        
        $assignment = TableRegistry::get('LikesFeeds');
        $query = $assignment->find();
        $query->select(['count' => $query->func()->count('id')]);
        $query->where(['LikesFeeds.feed_id'=>$id]);
        $assignment = $query->toArray();
        $assignment_count = $assignment[0]->count;
        return  $assignment_count;
        
    }
    
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $likesFeed = $this->LikesFeeds->newEntity();
        if ($this->request->is('post')) {
            $likesFeed = $this->LikesFeeds->patchEntity($likesFeed, $this->request->getData());
            if ($this->LikesFeeds->save($likesFeed)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesFeed->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesFeeds->Pages->find('list', ['limit' => 200]);
        $feeds = $this->LikesFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('likesFeed', 'pages', 'feeds'));
        $this->set('_serialize', ['likesFeed']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Likes Feed id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $likesFeed = $this->LikesFeeds->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $likesFeed = $this->LikesFeeds->patchEntity($likesFeed, $this->request->getData());
            if ($this->LikesFeeds->save($likesFeed)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesFeed->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes feed has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes feed could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesFeeds->Pages->find('list', ['limit' => 200]);
        $feeds = $this->LikesFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('likesFeed', 'pages', 'feeds'));
        $this->set('_serialize', ['likesFeed']);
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
    		    
    		    $page_id = $this->request->getData()['page_id'];
    		    $feed_id = $this->request->getData()['feed_id'];
    		    
    		    $likesFeeds= $this->LikesFeeds->find('all', array(
    		        'conditions' => array(
    		            'page_id' => $page_id,
    		            'feed_id' => $feed_id
    		        )
    		    ))->count();
    		    
    		    if($likesFeeds == 0)
    			 $this->add();
    		}
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The likes feed has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The likes feed could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    
    public function disable(){
    	$HttpJsonResult = array();
    	if ($this->request->is(['patch', 'post', 'put'])) {
    		$id = $this->request->getData()['id'];
    		
    		$this->delete($id);
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The likes feed has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The likes feed could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    
    /**
     * Delete method
     *
     * @param string|null $id Likes Feed id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $likesFeed = $this->LikesFeeds->get($id);
        if ($this->LikesFeeds->delete($likesFeed)) {
        	if($this->returnAPI){
        		$this->sucesso= true;
        		$this->idPK = $likesFeed->id;
        		return;
        	}
        	else{
            	$this->Flash->success(__('The likes feed has been deleted.'));
        	}
        } else {
        	if($this->returnAPI){
        		$this->sucesso= false;
        		return;
        	}
        	else{
            	$this->Flash->error(__('The likes feed could not be deleted. Please, try again.'));
        	}
        }

        return $this->redirect(['action' => 'index']);
    }
}
