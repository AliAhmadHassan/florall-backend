<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Contacts Controller
 *
 * @property \App\Model\Table\ContactsTable $Contacts
 */
class ContactsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Cities', 'Pages']
        ];
        $contacts = $this->paginate($this->Contacts);

        $this->set(compact('contacts'));
        $this->set('_serialize', ['contacts']);
    }

    /**
     * View method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $contact = $this->Contacts->get($id, [
            'contain' => ['Cities', 'Pages']
        ]);

        $this->set('contact', $contact);
        $this->set('_serialize', ['contact']);
    }
    
    public function getByPageId($id = null)
    {
    	$contacts = $this->Contacts->find('all', array('conditions' => ['page_id' => $id]));
    	
    	$this->set(compact('contacts'));
    	$this->set('_serialize', ['contacts']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $contact = $this->Contacts->newEntity();
        if ($this->request->is('post')) {
            $contact = $this->Contacts->patchEntity($contact, $this->request->getData());
            if ($this->Contacts->save($contact)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $contact->id;
            		return;
            	}
            	else{
	                $this->Flash->success(__('The contact has been saved.'));
    	            return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI)
            {
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The contact could not be saved. Please, try again.'));
            }
            
        }
        $cities = $this->Contacts->Cities->find('list', ['limit' => 200]);
        $pages = $this->Contacts->Pages->find('list', ['limit' => 200]);
        $this->set(compact('contact', 'cities', 'pages'));
        $this->set('_serialize', ['contact']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $contact = $this->Contacts->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contact = $this->Contacts->patchEntity($contact, $this->request->getData());
            if ($this->Contacts->save($contact)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $contact->id;
            		return;
            	}
            	else{
			    	$this->Flash->success(__('The contact has been saved.'));
			        return $this->redirect(['action' => 'index']);
	            }
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The contact could not be saved. Please, try again.'));
            }
            
        }
        $cities = $this->Contacts->Cities->find('list', ['limit' => 200]);
        $pages = $this->Contacts->Pages->find('list', ['limit' => 200]);
        $this->set(compact('contact', 'cities', 'pages'));
        $this->set('_serialize', ['contact']);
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
    			$HttpJsonResult['msg'] = 'The contact has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The contact could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);    	
    }

    /**
     * Delete method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contact = $this->Contacts->get($id);
        if ($this->Contacts->delete($contact)) {
            $this->Flash->success(__('The contact has been deleted.'));
        } else {
            $this->Flash->error(__('The contact could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
