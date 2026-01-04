<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsToday Controller
 *
 * @property \App\Model\Table\FeedsTodayTable $FeedsToday
 */
class FeedsTodayController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Feeds', 'Pages']
        ];
        $feedsToday = $this->paginate($this->FeedsToday);

        $this->set(compact('feedsToday'));
        $this->set('_serialize', ['feedsToday']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Today id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsToday = $this->FeedsToday->get($id, [
            'contain' => ['Feeds', 'Pages']
        ]);

        $this->set('feedsToday', $feedsToday);
        $this->set('_serialize', ['feedsToday']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
    	$feedsToday = $this->FeedsToday->newEntity();
    	if ($this->request->is('post')) {
    		$feedsToday = $this->FeedsToday->patchEntity($feedsToday, $this->request->getData());
    	}
    	$this->addWithEntity($feedsToday);    	
    }
    
    public function addWithEntity($feedsToday = null){
    	if ($this->request->is('post')) {
    		if ($this->FeedsToday->save($feedsToday)) {
    			if($this->returnAPI){
    				$this->sucesso= true;
    				$this->idPK = $feedsToday->id;
    				return;
    			}
    			else{
    				$this->Flash->success(__('The feeds today has been saved.'));
    				return $this->redirect(['action' => 'index']);
    			}
    		}
    		if($this->returnAPI){
    			$this->sucesso= false;
    			return;
    		}
    		else{
    			$this->Flash->error(__('The feeds today could not be saved. Please, try again.'));
    		}
    	}
    	$feeds = $this->FeedsToday->Feeds->find('list', ['limit' => 200]);
    	$pages = $this->FeedsToday->Pages->find('list', ['limit' => 200]);
    	$this->set(compact('feedsToday', 'feeds', 'pages'));
    	$this->set('_serialize', ['feedsToday']);
    }
    
    public function addWithFeedPage($feedId = null, $pageId = null){
    	$feedsToday = $this->FeedsToday->newEntity();
    	$feedsToday->feed_id = $feedId;
    	$feedsToday->page_id = $pageId;
    	
    	$this->addWithEntity($feedsToday);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Today id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsToday = $this->FeedsToday->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsToday = $this->FeedsToday->patchEntity($feedsToday, $this->request->getData());
            if ($this->FeedsToday->save($feedsToday)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $feedsToday->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The feeds today has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The feeds today could not be saved. Please, try again.'));
            }
        }
        $feeds = $this->FeedsToday->Feeds->find('list', ['limit' => 200]);
        $pages = $this->FeedsToday->Pages->find('list', ['limit' => 200]);
        $this->set(compact('feedsToday', 'feeds', 'pages'));
        $this->set('_serialize', ['feedsToday']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Today id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsToday = $this->FeedsToday->get($id);
        if ($this->FeedsToday->delete($feedsToday)) {
            $this->Flash->success(__('The feeds today has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds today could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
