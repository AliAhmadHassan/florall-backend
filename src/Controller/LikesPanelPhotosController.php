<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * LikesPanelPhotos Controller
 *
 * @property \App\Model\Table\LikesPanelPhotosTable $LikesPanelPhotos
 */
class LikesPanelPhotosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['PanelPhotos', 'Pages']
        ];
        $likesPanelPhotos = $this->paginate($this->LikesPanelPhotos);

        $this->set(compact('likesPanelPhotos'));
        $this->set('_serialize', ['likesPanelPhotos']);
    }

    /**
     * View method
     *
     * @param string|null $id Likes Panel Photo id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $likesPanelPhoto = $this->LikesPanelPhotos->get($id, [
            'contain' => ['PanelPhotos', 'Pages']
        ]);

        $this->set('likesPanelPhoto', $likesPanelPhoto);
        $this->set('_serialize', ['likesPanelPhoto']);
    }

    public function getByPageId($id = null)
    {
    	$likesPanelPhotos= $this->LikesPanelPhotos->find('all', array(
    			'conditions' => ['page_id' => $id]
    	));
    	
    	$this->set(compact('likesPanelPhotos'));
    	$this->set('_serialize', ['likesPanelPhotos']);
    }
    
    public function getByPanelPhotoId($id = null)
    {
    	$likesPanelPhotos= $this->LikesPanelPhotos->find('all', array(
    			'conditions' => ['panelPhoto_id' => $id]
    	));
    	
    	$this->set(compact('likesPanelPhotos'));
    	$this->set('_serialize', ['likesPanelPhotos']);
    }
    
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $likesPanelPhoto = $this->LikesPanelPhotos->newEntity();
        if ($this->request->is('post')) {
            $likesPanelPhoto = $this->LikesPanelPhotos->patchEntity($likesPanelPhoto, $this->request->getData());
            if ($this->LikesPanelPhotos->save($likesPanelPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesPanelPhoto->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes panel photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes panel photo could not be saved. Please, try again.'));
            }
        }
        $panelPhotos = $this->LikesPanelPhotos->PanelPhotos->find('list', ['limit' => 200]);
        $pages = $this->LikesPanelPhotos->Pages->find('list', ['limit' => 200]);
        $this->set(compact('likesPanelPhoto', 'panelPhotos', 'pages'));
        $this->set('_serialize', ['likesPanelPhoto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Likes Panel Photo id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $likesPanelPhoto = $this->LikesPanelPhotos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $likesPanelPhoto = $this->LikesPanelPhotos->patchEntity($likesPanelPhoto, $this->request->getData());
            if ($this->LikesPanelPhotos->save($likesPanelPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $likesPanelPhoto->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The likes panel photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The likes panel photo could not be saved. Please, try again.'));
            }
        }
        $panelPhotos = $this->LikesPanelPhotos->PanelPhotos->find('list', ['limit' => 200]);
        $pages = $this->LikesPanelPhotos->Pages->find('list', ['limit' => 200]);
        $this->set(compact('likesPanelPhoto', 'panelPhotos', 'pages'));
        $this->set('_serialize', ['likesPanelPhoto']);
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
    			$HttpJsonResult['msg'] = 'The likes panel photo has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The likes panel photo could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Likes Panel Photo id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $likesPanelPhoto = $this->LikesPanelPhotos->get($id);
        if ($this->LikesPanelPhotos->delete($likesPanelPhoto)) {
            $this->Flash->success(__('The likes panel photo has been deleted.'));
        } else {
            $this->Flash->error(__('The likes panel photo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
