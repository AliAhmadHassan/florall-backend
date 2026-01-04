<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * SharesCities Controller
 *
 * @property \App\Model\Table\SharesCitiesTable $SharesCities
 */
class SharesCitiesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Cities', 'Shares']
        ];
        $sharesCities = $this->paginate($this->SharesCities);

        $this->set(compact('sharesCities'));
        $this->set('_serialize', ['sharesCities']);
    }

    /**
     * View method
     *
     * @param string|null $id Shares City id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $sharesCity = $this->SharesCities->get($id, [
            'contain' => ['Cities', 'Shares']
        ]);

        $this->set('sharesCity', $sharesCity);
        $this->set('_serialize', ['sharesCity']);
    }
    
    public function getByCityId($id = null)
    {
    	$sharesCities= $this->SharesCities->find('all', array('conditions' => ['city_id' => $id]));
    	
    	$this->set(compact('sharesCities'));
    	$this->set('_serialize', ['sharesCities']);
    }
    
    public function getByShareId($id = null)
    {
    	$sharesCities= $this->SharesCities->find('all', array('conditions' => ['share_id' => $id]));
    	
    	$this->set(compact('sharesCities'));
    	$this->set('_serialize', ['sharesCities']);
    	
    	return $sharesCities;
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $sharesCity = $this->SharesCities->newEntity();
        if ($this->request->is('post')) {
            $sharesCity = $this->SharesCities->patchEntity($sharesCity, $this->request->getData());
            if ($this->SharesCities->save($sharesCity)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $sharesCity->id;
            		return;
            	}
            	else{
    	            $this->Flash->success(__('The shares city has been saved.'));
	                return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The shares city could not be saved. Please, try again.'));
            }
        }
        $cities = $this->SharesCities->Cities->find('list', ['limit' => 200]);
        $shares = $this->SharesCities->Shares->find('list', ['limit' => 200]);
        $this->set(compact('sharesCity', 'cities', 'shares'));
        $this->set('_serialize', ['sharesCity']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Shares City id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $sharesCity = $this->SharesCities->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $sharesCity = $this->SharesCities->patchEntity($sharesCity, $this->request->getData());
            if ($this->SharesCities->save($sharesCity)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $sharesCity->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The shares city has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The shares city could not be saved. Please, try again.'));
            }
        }
        $cities = $this->SharesCities->Cities->find('list', ['limit' => 200]);
        $shares = $this->SharesCities->Shares->find('list', ['limit' => 200]);
        $this->set(compact('sharesCity', 'cities', 'shares'));
        $this->set('_serialize', ['sharesCity']);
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
    			$HttpJsonResult['msg'] = 'The shares city has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The shares city could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Shares City id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $sharesCity = $this->SharesCities->get($id);
        if ($this->SharesCities->delete($sharesCity)) {
            $this->Flash->success(__('The shares city has been deleted.'));
        } else {
            $this->Flash->error(__('The shares city could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
