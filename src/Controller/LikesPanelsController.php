<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * LikesPanels Controller
 *
 * @property \App\Model\Table\LikesPanelsTable $LikesPanels
 */
class LikesPanelsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Panels']
        ];
        $likesPanels = $this->paginate($this->LikesPanels);

        $this->set(compact('likesPanels'));
        $this->set('_serialize', ['likesPanels']);
    }

    /**
     * View method
     *
     * @param string|null $id Likes Panel id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $likesPanel = $this->LikesPanels->get($id, [
            'contain' => ['Pages', 'Panels']
        ]);

        $this->set('likesPanel', $likesPanel);
        $this->set('_serialize', ['likesPanel']);
    }
    
    public function getByPageId($id = null)
    {
    	$likesPanels= $this->LikesPanels->find('all', array(
    			'conditions' => ['page_id' => $id]
    	));
    	
    	$this->set(compact('likesPanels'));
    	$this->set('_serialize', ['likesPanels']);
    }
    
    public function getByPanelId($id = null)
    {
    	$likesPanels= $this->LikesPanels->find('all', array(
    			'conditions' => ['panel_id' => $id]
    	));
    	
    	$this->set(compact('likesPanels'));
    	$this->set('_serialize', ['likesPanels']);
    }
	
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $likesPanel = $this->LikesPanels->newEntity();
        if ($this->request->is('post')) {
            $likesPanel = $this->LikesPanels->patchEntity($likesPanel, $this->request->getData());
            if ($this->LikesPanels->save($likesPanel)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesPanel->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes panel has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
    	        $this->Flash->error(__('The likes panel could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesPanels->Pages->find('list', ['limit' => 200]);
        $panels = $this->LikesPanels->Panels->find('list', ['limit' => 200]);
        $this->set(compact('likesPanel', 'pages', 'panels'));
        $this->set('_serialize', ['likesPanel']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Likes Panel id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $likesPanel = $this->LikesPanels->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $likesPanel = $this->LikesPanels->patchEntity($likesPanel, $this->request->getData());
            if ($this->LikesPanels->save($likesPanel)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesPanel->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes panel has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes panel could not be saved. Please, try again.'));
            }
        }
        $pages = $this->LikesPanels->Pages->find('list', ['limit' => 200]);
        $panels = $this->LikesPanels->Panels->find('list', ['limit' => 200]);
        $this->set(compact('likesPanel', 'pages', 'panels'));
        $this->set('_serialize', ['likesPanel']);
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
    			$HttpJsonResult['msg'] = 'The likes panel has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The likes panel could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Likes Panel id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $likesPanel = $this->LikesPanels->get($id);
        if ($this->LikesPanels->delete($likesPanel)) {
            $this->Flash->success(__('The likes panel has been deleted.'));
        } else {
            $this->Flash->error(__('The likes panel could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
