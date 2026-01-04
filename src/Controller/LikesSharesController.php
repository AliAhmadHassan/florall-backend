<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * LikesShares Controller
 *
 * @property \App\Model\Table\LikesSharesTable $LikesShares
 */
class LikesSharesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Shares']
        ];
        $likesShares = $this->paginate($this->LikesShares);

        $this->set(compact('likesShares'));
        $this->set('_serialize', ['likesShares']);
    }

    /**
     * View method
     *
     * @param string|null $id Likes Share id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $likesShare = $this->LikesShares->get($id, [
            'contain' => ['Pages', 'Shares']
        ]);

        $this->set('likesShare', $likesShare);
        $this->set('_serialize', ['likesShare']);
    }
    
    public function getByPageId($id = null)
    {
    	$likesShares= $this->LikesShares->find('all', array(
    			'conditions' => ['page_id' => $id]
    	));
    	
    	$this->set(compact('likesShares'));
    	$this->set('_serialize', ['likesShares']);
    }
    
    public function getByShareId($id = null)
    {
    	$likesShares= $this->LikesShares->find('all', array(
    			'conditions' => ['share_id' => $id]
    	));
    	
    	$this->set(compact('likesShares'));
    	$this->set('_serialize', ['likesShares']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $likesShare = $this->LikesShares->newEntity();
        if ($this->request->is('post')) {
            $likesShare = $this->LikesShares->patchEntity($likesShare, $this->request->getData());
            if ($this->LikesShares->save($likesShare)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesShare->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesShares->Pages->find('list', ['limit' => 200]);
        $shares = $this->LikesShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('likesShare', 'pages', 'shares'));
        $this->set('_serialize', ['likesShare']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Likes Share id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $likesShare = $this->LikesShares->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $likesShare = $this->LikesShares->patchEntity($likesShare, $this->request->getData());
            if ($this->LikesShares->save($likesShare)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesShare->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesShares->Pages->find('list', ['limit' => 200]);
        $shares = $this->LikesShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('likesShare', 'pages', 'shares'));
        $this->set('_serialize', ['likesShare']);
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
    			$HttpJsonResult['msg'] = 'The likes share has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The likes share could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Likes Share id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $likesShare = $this->LikesShares->get($id);
        if ($this->LikesShares->delete($likesShare)) {
            $this->Flash->success(__('The likes share has been deleted.'));
        } else {
            $this->Flash->error(__('The likes share could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
