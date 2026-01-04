<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PanelPhotos Controller
 *
 * @property \App\Model\Table\PanelPhotosTable $PanelPhotos
 */
class PanelPhotosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Panels']
        ];
        $panelPhotos = $this->paginate($this->PanelPhotos);

        $this->set(compact('panelPhotos'));
        $this->set('_serialize', ['panelPhotos']);
    }

    /**
     * View method
     *
     * @param string|null $id Panel Photo id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $panelPhoto = $this->PanelPhotos->get($id, [
            'contain' => ['Panels']
        ]);

        $this->set('panelPhoto', $panelPhoto);
        $this->set('_serialize', ['panelPhoto']);
    }
    
    public function getByPageId($id = null)
    {
    	$panelPhotos= $this->PanelPhotos->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('panelPhotos'));
    	$this->set('_serialize', ['panelPhotos']);
    }

    public function getByPanelId($id = null)
    {
        
        $panelPhotos= $this->PanelPhotos->find('all', array(
                'conditions' => ['panel_id' => $id],
                'order' => 'id'
        ));
        
        $this->set(compact('panelPhotos'));
        $this->set('_serialize', ['panelPhotos']);
    }


    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $panelPhoto = $this->PanelPhotos->newEntity();
        if ($this->request->is('post')) {
            $panelPhoto = $this->PanelPhotos->patchEntity($panelPhoto, $this->request->getData());
            
            
            if ($this->PanelPhotos->save($panelPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panelPhoto->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel photo could not be saved. Please, try again.'));
            }
        }
        $panels = $this->PanelPhotos->Panels->find('list', ['limit' => 200]);
        $this->set(compact('panelPhoto', 'panels'));
        $this->set('_serialize', ['panelPhoto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Panel Photo id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $panelPhoto = $this->PanelPhotos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $panelPhoto = $this->PanelPhotos->patchEntity($panelPhoto, $this->request->getData());
            
            if($panelPhoto->photo_patch != "")
            	$panelPhoto->photo_patch = (new images())->save($panelPhoto->photo_patch);
            
            if ($this->PanelPhotos->save($panelPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $panelPhoto->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The panel photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The panel photo could not be saved. Please, try again.'));
            }
        }
        $panels = $this->PanelPhotos->Panels->find('list', ['limit' => 200]);
        $this->set(compact('panelPhoto', 'panels'));
        $this->set('_serialize', ['panelPhoto']);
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
    			$HttpJsonResult['msg'] = 'The panel photo has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The panel photo could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Panel Photo id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $panelPhoto = $this->PanelPhotos->get($id);
        if ($this->PanelPhotos->delete($panelPhoto)) {
            $this->Flash->success(__('The panel photo has been deleted.'));
        } else {
            $this->Flash->error(__('The panel photo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
