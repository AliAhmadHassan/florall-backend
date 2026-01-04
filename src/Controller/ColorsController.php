<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Colors Controller
 *
 * @property \App\Model\Table\ColorsTable $Colors
 */
class ColorsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Flowers']
        ];
        $colors = $this->paginate($this->Colors);

        $this->set(compact('colors'));
        $this->set('_serialize', ['colors']);
    }

    /**
     * View method
     *
     * @param string|null $id Color id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $color = $this->Colors->get($id, [
            'contain' => ['Flowers']
        ]);

        $this->set('color', $color);
        $this->set('_serialize', ['color']);
    }
    
    public function getByflowerId($id = null)
    {
    	$colors= $this->Colors->find('all', array('conditions' => ['flower_id' => $id]));

    	
    	$this->set(compact('colors'));
    	$this->set('_serialize', ['colors']);
    	
    	return $colors;
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $color = $this->Colors->newEntity();
        if ($this->request->is('post')) {
            $color = $this->Colors->patchEntity($color, $this->request->getData());
            if ($this->Colors->save($color)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $color->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The color has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The color could not be saved. Please, try again.'));
            }
        }
        $flowers = $this->Colors->Flowers->find('list', ['limit' => 200]);
        $this->set(compact('color', 'flowers'));
        $this->set('_serialize', ['color']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Color id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $color = $this->Colors->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $color = $this->Colors->patchEntity($color, $this->request->getData());
            if ($this->Colors->save($color)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $color->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The color has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The color could not be saved. Please, try again.'));
            }
        }
        $flowers = $this->Colors->Flowers->find('list', ['limit' => 200]);
        $this->set(compact('color', 'flowers'));
        $this->set('_serialize', ['color']);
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
    			$HttpJsonResult['msg'] = 'The color has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The color could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Color id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $color = $this->Colors->get($id);
        if ($this->Colors->delete($color)) {
            $this->Flash->success(__('The color has been deleted.'));
        } else {
            $this->Flash->error(__('The color could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
