<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Controller\Component\images;

/**
 * Panels Controller
 *
 * @property \App\Model\Table\PanelsTable $Panels
 */
class PanelsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'PanelTopics']
        ];
        $panels = $this->paginate($this->Panels);

        $this->set(compact('panels'));
        $this->set('_serialize', ['panels']);
    }

    /**
     * View method
     *
     * @param string|null $id Panel id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $panel = $this->Panels->get($id, [
            'contain' => ['Pages', 'PanelTopics', 'LikesPanels', 'PanelPhotos']
        ]);

        $this->set('panel', $panel);
        $this->set('_serialize', ['panel']);
    }
    
     public function getById($id = null)
    {
        $panels= $this->Panels->find('all', array(
                'conditions' => array(
                    'id' => $id
                ),
                'order' => 'id'
        ));
        
        $this->set(compact('panels'));
        $this->set('_serialize', ['panels']);
    }

    public function getByPageId($id = null)
    {
    	$panels= $this->Panels->find('all', array(
    			'conditions' => array(
    				'page_id' => $id,
    				'active' => true
    			),
    			'order' => 'id'
    	));
    	
    	$this->set(compact('panels'));
    	$this->set('_serialize', ['panels']);
    }

    public function getByDescription($id = null)
    {
    	$panels = $this->Panels->find('all', array(
    			'conditions' => [
    					'description like' => '%'.$id.'%'
    			]
    	));
    	
    	return $panels;
    }
    
    public function getByPanelTopicId($id = null)
    {
    	$panels= $this->Panels->find('all', array(
    			'conditions' => array(
    					'PanelTopic_id' => $id,
    					'active' => true
    			),
    			'order' => 'id'
    	));
    	
    	$this->set(compact('panels'));
    	$this->set('_serialize', ['panels']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $panel = $this->Panels->newEntity();
        if ($this->request->is(['patch', 'post', 'put'])) {

            $panel = $this->Panels->patchEntity($panel, $this->request->getData());

            if($panel->path_cover != "")
                $panel->path_cover = (new images())->save($panel->path_cover);
            
            if ($this->Panels->save($panel)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panel->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel could not be saved. Please, try again.'));
            }
        }

        $pages = $this->Panels->Pages->find('list', ['limit' => 200]);
        $panelTopics = $this->Panels->PanelTopics->find('list', ['limit' => 200]);

        $this->set(compact('panel', 'pages', 'panelTopics'));
        $this->set('_serialize', ['panel']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Panel id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $panel = $this->Panels->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            if($panel->patch_cover != "")
                $panel->patch_cover = (new images())->save($panel->patch_cover);
            
            $panel = $this->Panels->patchEntity($panel, $this->request->getData());
            if ($this->Panels->save($panel)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panel->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel could not be saved. Please, try again.'));
            }
        }

        $pages = $this->Panels->Pages->find('list', ['limit' => 200]);
        $panelTopics = $this->Panels->PanelTopics->find('list', ['limit' => 200]);

        $this->set(compact('panel', 'pages', 'panelTopics'));
        $this->set('_serialize', ['panel']);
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
    			$HttpJsonResult['msg'] = 'The panel has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The panel could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    
    public function disable($id){
    	$HttpJsonResult= array();
    	$panel= $this->Panels->get($id, [
    			'contain' => []
    	]);
    	
    	$panel->active = false;
    	if ($this->Panels->save($panel)) {
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The panel has been saved.';
    		$HttpJsonResult['pk'] = $id;
    	}
    	else
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'The panel could not be saved. Please, try again.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    /**
     * Delete method
     *
     * @param string|null $id Panel id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $panel = $this->Panels->get($id);
        if ($this->Panels->delete($panel)) {
            $this->Flash->success(__('The panel has been deleted.'));
        } else {
            $this->Flash->error(__('The panel could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
