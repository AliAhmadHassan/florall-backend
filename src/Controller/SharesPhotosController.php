<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * SharesPhotos Controller
 *
 * @property \App\Model\Table\SharesPhotosTable $SharesPhotos
 */
class SharesPhotosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Shares']
        ];
        $sharesPhotos = $this->paginate($this->SharesPhotos);

        $this->set(compact('sharesPhotos'));
        $this->set('_serialize', ['sharesPhotos']);
    }

    /**
     * View method
     *
     * @param string|null $id Shares Photo id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $sharesPhoto = $this->SharesPhotos->get($id, [
            'contain' => ['Shares']
        ]);

        $this->set('sharesPhoto', $sharesPhoto);
        $this->set('_serialize', ['sharesPhoto']);
    }
    
    public function getByShareId($id = null)
    {
    	$sharesPhotos= $this->SharesPhotos->find('all', array('conditions' => ['share_id' => $id]));
    	
    	$this->set(compact('sharesPhotos'));
    	$this->set('_serialize', ['sharesPhotos']);
    	
    	return $sharesPhotos;
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $sharesPhoto = $this->SharesPhotos->newEntity();
        if ($this->request->is('post')) {
            $sharesPhoto = $this->SharesPhotos->patchEntity($sharesPhoto, $this->request->getData());
            
            $sharesPhoto->photoPatch = (new images())->save($sharesPhoto->photoPatch);
            
            if ($this->SharesPhotos->save($sharesPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $sharesPhoto->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The shares photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The shares photo could not be saved. Please, try again.'));
            }
        }
        $shares = $this->SharesPhotos->Shares->find('list', ['limit' => 200]);
        $this->set(compact('sharesPhoto', 'shares'));
        $this->set('_serialize', ['sharesPhoto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Shares Photo id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $sharesPhoto = $this->SharesPhotos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $sharesPhoto = $this->SharesPhotos->patchEntity($sharesPhoto, $this->request->getData());
            
            $sharesPhoto->photoPatch = (new images())->save($sharesPhoto->photoPatch);
            
            if ($this->SharesPhotos->save($sharesPhoto)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $sharesPhoto->id;
            		return;
            	}
            	else{
            		$this->Flash->success(__('The shares photo has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The shares photo could not be saved. Please, try again.'));
            }
        }
        $shares = $this->SharesPhotos->Shares->find('list', ['limit' => 200]);
        $this->set(compact('sharesPhoto', 'shares'));
        $this->set('_serialize', ['sharesPhoto']);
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
    			$HttpJsonResult['msg'] = 'The shares photo has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The shares photo could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Shares Photo id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $sharesPhoto = $this->SharesPhotos->get($id);
        if ($this->SharesPhotos->delete($sharesPhoto)) {
            $this->Flash->success(__('The shares photo has been deleted.'));
        } else {
            $this->Flash->error(__('The shares photo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
