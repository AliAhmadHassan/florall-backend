<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * CommentsShares Controller
 *
 * @property \App\Model\Table\CommentsSharesTable $CommentsShares
 */
class CommentsSharesController extends AppController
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
        $commentsShares = $this->paginate($this->CommentsShares);

        $this->set(compact('commentsShares'));
        $this->set('_serialize', ['commentsShares']);
    }

    /**
     * View method
     *
     * @param string|null $id Comments Share id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $commentsShare = $this->CommentsShares->get($id, [
            'contain' => ['Pages', 'Shares']
        ]);

        $this->set('commentsShare', $commentsShare);
        $this->set('_serialize', ['commentsShare']);
    }
    
    
    public function getByPageId($id = null)
    {
    	$commentsShares= $this->CommentsShares->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('commentsShares'));
    	$this->set('_serialize', ['commentsShares']);
    }
    
    public function getByShareId($id = null)
    {
    	$commentsShares= $this->CommentsShares->find('all', array(
    			'conditions' => ['shares_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('commentsShares'));
    	$this->set('_serialize', ['commentsShares']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $commentsShare = $this->CommentsShares->newEntity();
        if ($this->request->is('post')) {
            $commentsShare = $this->CommentsShares->patchEntity($commentsShare, $this->request->getData());
            if ($this->CommentsShares->save($commentsShare)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $commentsShare->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The comments share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The comments share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->CommentsShares->Pages->find('list', ['limit' => 200]);
        $shares = $this->CommentsShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('commentsShare', 'pages', 'shares'));
        $this->set('_serialize', ['commentsShare']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Comments Share id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $commentsShare = $this->CommentsShares->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $commentsShare = $this->CommentsShares->patchEntity($commentsShare, $this->request->getData());
            if ($this->CommentsShares->save($commentsShare)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $commentsShare->id;
            		return;
            	}
            	else{
            		$this->Flash->success(__('The comments share has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The comments share could not be saved. Please, try again.'));
            }
        }
        $pages = $this->CommentsShares->Pages->find('list', ['limit' => 200]);
        $shares = $this->CommentsShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('commentsShare', 'pages', 'shares'));
        $this->set('_serialize', ['commentsShare']);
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
    			$HttpJsonResult['msg'] = 'The comments share has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The comments share could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Comments Share id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $commentsShare = $this->CommentsShares->get($id);
        if ($this->CommentsShares->delete($commentsShare)) {
            $this->Flash->success(__('The comments share has been deleted.'));
        } else {
            $this->Flash->error(__('The comments share could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
