<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Invites Controller
 *
 * @property \App\Model\Table\InvitesTable $Invites
 */
class InvitesController extends AppController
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
        $invites = $this->paginate($this->Invites);

        $this->set(compact('invites'));
        $this->set('_serialize', ['invites']);
    }

    /**
     * View method
     *
     * @param string|null $id Invite id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $invite = $this->Invites->get($id, [
            'contain' => ['Pages']
        ]);

        $this->set('invite', $invite);
        $this->set('_serialize', ['invite']);
    }
    
    public function getByPageId($id = null)
    {
    	$invites= $this->Invites->find('all', array(
    			'conditions' => ['page_id' => $id],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('invites'));
    	$this->set('_serialize', ['invites']);
    }
    
    
    public function getInvitesToSend($id = null)
    {
    	$invites= $this->Invites->find('all', array(
    			'conditions' => ['sended' => false],
    			'order' => 'id'
    	));
    	
    	$this->set(compact('invites'));
    	$this->set('_serialize', ['invites']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $invite = $this->Invites->newEntity();
        if ($this->request->is('post')) {
            $invite = $this->Invites->patchEntity($invite, $this->request->getData());
            if ($this->Invites->save($invite)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $invite->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The invite has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The invite could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Invites->Pages->find('list', ['limit' => 200]);
        $this->set(compact('invite', 'pages'));
        $this->set('_serialize', ['invite']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Invite id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $invite = $this->Invites->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $invite = $this->Invites->patchEntity($invite, $this->request->getData());
            if ($this->Invites->save($invite)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $invite->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The invite has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The invite could not be saved. Please, try again.'));
            }
        }
        $pages = $this->Invites->Pages->find('list', ['limit' => 200]);
        $this->set(compact('invite', 'pages'));
        $this->set('_serialize', ['invite']);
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
    			$HttpJsonResult['msg'] = 'The invite has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The invite could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Invite id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $invite = $this->Invites->get($id);
        if ($this->Invites->delete($invite)) {
            $this->Flash->success(__('The invite has been deleted.'));
        } else {
            $this->Flash->error(__('The invite could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
