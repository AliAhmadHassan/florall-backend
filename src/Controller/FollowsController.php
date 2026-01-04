<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Follows Controller
 *
 * @property \App\Model\Table\FollowsTable $Follows
 */
class FollowsController extends AppController
{
	
	/**
	 * Index method
	 *
	 * @return \Cake\Network\Response|null
	 */
	public function index()
	{
		$this->paginate = [
				'contain' => ['Follows', 'Pages']
		];
		$follows = $this->paginate($this->Follows);
		
		$this->set(compact('follows'));
		$this->set('_serialize', ['follows']);
	}
	
	/**
	 * View method
	 *
	 * @param string|null $id Follow id.
	 * @return \Cake\Network\Response|null
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function view($id = null)
	{
		$follow = $this->Follows->get($id, [
				'contain' => ['Follows', 'Pages']
		]);
		
		$this->set('follow', $follow);
		$this->set('_serialize', ['follow']);
	}
	
	public function getByPageId($id = null)
	{
		$follows= $this->follows->find('all', array(
				'conditions' => ['page_id' => $id],
				'order' => 'id'
		));
		
		$this->set(compact('follows'));
		$this->set('_serialize', ['follows']);
	}
	
	public function countByIAmBeingfollowed($id = null)
	{
	    $follows = $this->Follows->find('all', array(
				'conditions' => ['page_id' => $id],
				'accepted' => true
		))->count();
		
		    return $follows;
		
		
	}
	public function countByIAmFollowing($id = null)
	{
		$follows = $this->Follows->find('all', array(
				'conditions' => ['follows_id' => $id],
				'accepted' => true
		))->count();
		
		    return $follows;
		
	}
	
	public function getByToAcept($id = null)
	{
		$follows= $this->Follows->find('all', array(
				'conditions' => array(
						'page_id' => $id,
						'accepted' => false
				),
				'order' => 'id'
		));
		
		$this->set(compact('follows'));
		$this->set('_serialize', ['follows']);
	}
	
	public function getFriends($id = null)
	{
		$followsTemp = $this->Follows->find('all', array(
				'conditions' => array(
						'page_id' => $id,
						'accepted' => true
				)
		));
		
		 $friends = array();
		 
		 foreach ($followsTemp as $item){
		 $friendTemp = array();
		 
		 $page = (new PagesController())->getByPageId_Entity($item->follows_id);
		 
		 
		 if($page->name == "Default"){
		     $users = (new UsersController())->getById_Entity($page->user_id);
		 	$friendTemp["name"] = $users->name;
		 	$friendTemp["type"] = "user";
		 }
		 else{
		 	$friendTemp["name"] = $page->name;
		 	$friendTemp["type"] = "page";
		 }
		 $friendTemp["usName"] = $users->username;
		 $friendTemp["perfilPath"] = $page->photo_patch;
		 $friendTemp["id"] = $page->id;
		 
		 $friends[] = $friendTemp;
		 }
		 
		$this->set(compact('friends'));
		$this->set('_serialize', ['friends']);
	}
	
	
	public function getFriendsInternal($id = null)
	{
	    $followsTemp = $this->Follows->find('all', array(
	        'conditions' => array(
	            'page_id' => $id,
	            'accepted' => true
	        )
	    ));
	    
	    $friends = array();
	    
	    foreach ($followsTemp as $item){
	        $friendTemp = array();
	        
	        $page = (new PagesController())->getByPageId_Entity($item->follows_id);
	        
	        
	        if($page->name == "Default"){
	            $users = (new UsersController())->getById_Entity($page->user_id);
	            $friendTemp["name"] = $users->name;
	            $friendTemp["type"] = "user";
	        }
	        else{
	            $friendTemp["name"] = $page->name;
	            $friendTemp["type"] = "page";
	        }
	        $friendTemp["usName"] = $users->username;
	        $friendTemp["perfilPath"] = $page->photo_patch;
	        $friendTemp["id"] = $page->id;
	        
	        $friends[] = $friendTemp;
	    }
	    
	   return $friends;
	}
	
	
	/**
	 * Add method
	 *
	 * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
	 */
	public function add()
	{
		$follow = $this->Follows->newEntity();
		if ($this->request->is('post')) {
			$follow = $this->Follows->patchEntity($follow, $this->request->getData());
			if ($this->Follows->save($follow)) {
				if($this->returnAPI){
					$this->sucesso= true;
					$this->idPK = $follow->id;
					return;
				}
				else{
					$this->Flash->success(__('The follow has been saved.'));
					return $this->redirect(['action' => 'index']);
				}
			}
			if($this->returnAPI){
				$this->sucesso= false;
				return;
			}
			else{
				$this->Flash->error(__('The follow could not be saved. Please, try again.'));
			}
		}
		$follows = $this->Follows->Follows->find('list', ['limit' => 200]);
		$pages = $this->Follows->Pages->find('list', ['limit' => 200]);
		$this->set(compact('follow', 'follows', 'pages'));
		$this->set('_serialize', ['follow']);
	}
	
	/**
	 * Edit method
	 *
	 * @param string|null $id Follow id.
	 * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
	 * @throws \Cake\Network\Exception\NotFoundException When record not found.
	 */
	public function edit($id = null)
	{
		$follow = $this->Follows->get($id, [
				'contain' => []
		]);
		if ($this->request->is(['patch', 'post', 'put'])) {
			$follow = $this->Follows->patchEntity($follow, $this->request->getData());
			if ($this->Follows->save($follow)) {
				if($this->returnAPI){
					$this->sucesso= true;
					$this->idPK = $follow->id;
					return;
				}
				else{
					$this->Flash->success(__('The follow has been saved.'));
					return $this->redirect(['action' => 'index']);
				}
			}
			if($this->returnAPI){
				$this->sucesso= false;
				return;
			}
			else{
				$this->Flash->error(__('The follow could not be saved. Please, try again.'));
			}
		}
		$follows = $this->Follows->Follows->find('list', ['limit' => 200]);
		$pages = $this->Follows->Pages->find('list', ['limit' => 200]);
		$this->set(compact('follow', 'follows', 'pages'));
		$this->set('_serialize', ['follow']);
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
				$HttpJsonResult['msg'] = 'The follow has been saved.';
				$HttpJsonResult['pk'] = $this->idPK;
			}
			else{
				$HttpJsonResult['status'] = 0;
				$HttpJsonResult['msg'] = 'The follow could not be saved. Please, try again.';
				$HttpJsonResult['pk'] = 0;
			}
		}
		$this->set(compact('HttpJsonResult'));
		$this->set('_serialize', ['HttpJsonResult']);
	}
	
	/**
	 * Delete method
	 *
	 * @param string|null $id Follow id.
	 * @return \Cake\Network\Response|null Redirects to index.
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function delete($id = null)
	{
		$this->request->allowMethod(['post', 'delete']);
		$follow = $this->Follows->get($id);
		if ($this->Follows->delete($follow)) {
			$this->Flash->success(__('The follow has been deleted.'));
		} else {
			$this->Flash->error(__('The follow could not be deleted. Please, try again.'));
		}
		
		return $this->redirect(['action' => 'index']);
	}
}
