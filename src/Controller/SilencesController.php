<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Silences Controller
 *
 * @property \App\Model\Table\SilencesTable $Silences
 */
class SilencesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages']
        ];
        $silences = $this->paginate($this->Silences);

        $this->set(compact('silences'));
        $this->set('_serialize', ['silences']);
    }

    /**
     * View method
     *
     * @param string|null $id Silence id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $silence = $this->Silences->get($id, [
            'contain' => ['Pages']
        ]);

        $this->set('silence', $silence);
        $this->set('_serialize', ['silence']);
    }
    
    public function getByPageId($id = null)
    {
    	$silences = $this->Silences->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('silences'));
    	$this->set('_serialize', ['silences']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $silence = $this->Silences->newEntity();
        if ($this->request->is('post')) {
            $silence = $this->Silences->patchEntity($silence, $this->request->getData());
            if ($this->Silences->save($silence)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $silence->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The silence has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The silence could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Silences->Pages->find('list', ['limit' => 200]);
        $this->set(compact('silence', 'pages'));
        $this->set('_serialize', ['silence']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Silence id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $silence = $this->Silences->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $silence = $this->Silences->patchEntity($silence, $this->request->getData());
            if ($this->Silences->save($silence)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $silence->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The silence has been saved.'));
	                return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The silence could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Silences->Pages->find('list', ['limit' => 200]);
        $this->set(compact('silence', 'pages'));
        $this->set('_serialize', ['silence']);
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
    			$HttpJsonResult['msg'] = 'The silence has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The silence could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Silence id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $silence = $this->Silences->get($id);
        if ($this->Silences->delete($silence)) {
            $this->Flash->success(__('The silence has been deleted.'));
        } else {
            $this->Flash->error(__('The silence could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
