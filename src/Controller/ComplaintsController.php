<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Complaints Controller
 *
 * @property \App\Model\Table\ComplaintsTable $Complaints
 */
class ComplaintsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Feeds']
        ];
        $complaints = $this->paginate($this->Complaints);

        $this->set(compact('complaints'));
        $this->set('_serialize', ['complaints']);
    }

    /**
     * View method
     *
     * @param string|null $id Complaint id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $complaint = $this->Complaints->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('complaint', $complaint);
        $this->set('_serialize', ['complaint']);
    }
    
    public function getByPageId($id = null)
    {
    	$complaints= $this->Complaints->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('complaints'));
    	$this->set('_serialize', ['complaints']);
    }
    
    public function getByFeedId($id = null)
    {
    	$complaints= $this->Complaints->find('all', array(
    			'conditions' => ['feed_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('complaints'));
    	$this->set('_serialize', ['complaints']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $complaint = $this->Complaints->newEntity();
        if ($this->request->is('post')) {
            $complaint = $this->Complaints->patchEntity($complaint, $this->request->getData());
            if ($this->Complaints->save($complaint)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $complaint->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The complaint has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The complaint could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Complaints->Pages->find('list', ['limit' => 200]);
        $feeds = $this->Complaints->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('complaint', 'pages', 'feeds'));
        $this->set('_serialize', ['complaint']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Complaint id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $complaint = $this->Complaints->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $complaint = $this->Complaints->patchEntity($complaint, $this->request->getData());
            if ($this->Complaints->save($complaint)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $complaint->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The complaint has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The complaint could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Complaints->Pages->find('list', ['limit' => 200]);
        $feeds = $this->Complaints->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('complaint', 'pages', 'feeds'));
        $this->set('_serialize', ['complaint']);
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
    			$HttpJsonResult['msg'] = 'The complaint has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The complaint could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Complaint id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $complaint = $this->Complaints->get($id);
        if ($this->Complaints->delete($complaint)) {
            $this->Flash->success(__('The complaint has been deleted.'));
        } else {
            $this->Flash->error(__('The complaint could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
