<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PanelTopics Controller
 *
 * @property \App\Model\Table\PanelTopicsTable $PanelTopics
 */
class PanelTopicsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $panelTopics = $this->paginate($this->PanelTopics);

        $this->set(compact('panelTopics'));
        $this->set('_serialize', ['panelTopics']);
    }

    /**
     * View method
     *
     * @param string|null $id Panel Topic id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $panelTopic = $this->PanelTopics->get($id, [
            'contain' => []
        ]);

        $this->set('panelTopic', $panelTopic);
        $this->set('_serialize', ['panelTopic']);
    }
    
    public function getByPageId($id = null)
    {
    	$commentsFeeds= $this->CommentsFeeds->find('all', array(
    			'conditions' => array(
    				'page_id' => $id,
    				'active' => true),
    			'order' => 'id'
    	));
    	
    	$this->set(compact('commentsFeeds'));
    	$this->set('_serialize', ['commentsFeeds']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $panelTopic = $this->PanelTopics->newEntity();
        if ($this->request->is('post')) {
            $panelTopic = $this->PanelTopics->patchEntity($panelTopic, $this->request->getData());
            if ($this->PanelTopics->save($panelTopic)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panelTopic->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel topic has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel topic could not be saved. Please, try again.'));
            }
        }
        $this->set(compact('panelTopic'));
        $this->set('_serialize', ['panelTopic']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Panel Topic id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $panelTopic = $this->PanelTopics->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $panelTopic = $this->PanelTopics->patchEntity($panelTopic, $this->request->getData());
            if ($this->PanelTopics->save($panelTopic)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panelTopic->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel topic has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel topic could not be saved. Please, try again.'));
            }
        }
        $this->set(compact('panelTopic'));
        $this->set('_serialize', ['panelTopic']);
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
    			$HttpJsonResult['msg'] = 'The panel topic has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The panel topic could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    public function disable($id){
    	$HttpJsonResult= array();
    	$panelTopic= $this->PanelTopics->get($id, [
    			'contain' => []
    	]);
    	
    	$panelTopic->active = false;
    	if ($this->PanelTopics->save($panelTopic)) {
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The panel topic has been saved.';
    		$HttpJsonResult['pk'] = $id;
    	}
    	else
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The panel topic could not be saved. Please, try again.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Panel Topic id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $panelTopic = $this->PanelTopics->get($id);
        if ($this->PanelTopics->delete($panelTopic)) {
            $this->Flash->success(__('The panel topic has been deleted.'));
        } else {
            $this->Flash->error(__('The panel topic could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
