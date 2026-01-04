<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Flowers Controller
 *
 * @property \App\Model\Table\FlowersTable $Flowers
 */
class FlowersController extends AppController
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
        $flowers = $this->paginate($this->Flowers);

        $this->set(compact('flowers'));
        $this->set('_serialize', ['flowers']);
    }

    /**
     * View method
     *
     * @param string|null $id Flower id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $flower = $this->Flowers->get($id, [
            'contain' => ['Shares', 'Colors']
        ]);

        $this->set('flower', $flower);
        $this->set('_serialize', ['flower']);
    }

    public function getByShareId($id = null)
    {
    	$flowers= $this->Flowers->find('all', array('conditions' => ['share_id' => $id]));
    	
    	$this->set(compact('flowers'));
    	$this->set('_serialize', ['flowers']);
    	
    	return $flowers;
    }
    
    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $flower = $this->Flowers->newEntity();
        if ($this->request->is('post')) {
            $flower = $this->Flowers->patchEntity($flower, $this->request->getData());
            if ($this->Flowers->save($flower)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $flower->id;
            		return;
            	}
            	else{
	                $this->Flash->success(__('The flower has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The flower could not be saved. Please, try again.'));
            }
        }
        $shares = $this->Flowers->Shares->find('list', ['limit' => 200]);
        $this->set(compact('flower', 'shares'));
        $this->set('_serialize', ['flower']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Flower id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $flower = $this->Flowers->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $flower = $this->Flowers->patchEntity($flower, $this->request->getData());
            if ($this->Flowers->save($flower)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $flower->id;
            		return;
            	}
            	else{
	                $this->Flash->success(__('The flower has been saved.'));
    	            return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The flower could not be saved. Please, try again.'));
            }
        }
        $shares = $this->Flowers->Shares->find('list', ['limit' => 200]);
        $this->set(compact('flower', 'shares'));
        $this->set('_serialize', ['flower']);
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
    			$HttpJsonResult['msg'] = 'The flower has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The flower could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Flower id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $flower = $this->Flowers->get($id);
        if ($this->Flowers->delete($flower)) {
            $this->Flash->success(__('The flower has been deleted.'));
        } else {
            $this->Flash->error(__('The flower could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
